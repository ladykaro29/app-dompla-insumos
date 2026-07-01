<?php
require_once APP_PATH . '/models/Factura.php';
require_once APP_PATH . '/models/Cliente.php';
require_once APP_PATH . '/models/Producto.php';

class FacturacionController {

    public static function index() {
        $busqueda = $_GET['q'] ?? '';
        $estado   = $_GET['estado'] ?? '';
        $facturas = Factura::todas($busqueda, $estado);
        include APP_PATH . '/views/facturacion/index.php';
    }

    public static function nueva() {
        $numero     = Factura::siguienteNumero();
        $csrf_token = Auth::generateCSRF();
        include APP_PATH . '/views/facturacion/nueva.php';
    }

    public static function guardar() {
        if (!Auth::validateCSRF($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token inválido.'];
            header('Location: /facturacion/nueva');
            exit();
        }

        // Validar cliente
        if (empty($_POST['cliente_id'])) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Debes seleccionar un cliente.'];
            header('Location: /facturacion/nueva');
            exit();
        }

        // Parsear items del formulario
        $items = [];
        $productos_ids    = $_POST['producto_id'] ?? [];
        $cantidades       = $_POST['cantidad'] ?? [];
        $precios          = $_POST['precio_unitario'] ?? [];
        $pcts_iva         = $_POST['pct_iva'] ?? [];

        $subtotal = 0;
        $total_iva = 0;
        $total_exento = 0;
        $base_imponible = 0;

        foreach ($productos_ids as $i => $prod_id) {
            if (!$prod_id || !($cantidades[$i] ?? 0)) continue;
            $cant    = (float)$cantidades[$i];
            $precio  = (float)$precios[$i];
            $pct_iva = (float)($pcts_iva[$i] ?? 0);
            
            $subtotal_linea = $cant * $precio;
            $subtotal_sin_iva = $cant * ($precio / (1 + $pct_iva / 100));
            $iva_monto = $subtotal_linea - $subtotal_sin_iva;

            if ($pct_iva == 0) {
                $total_exento += $subtotal_linea;
            } else {
                $base_imponible += $subtotal_sin_iva;
            }

            $subtotal += $subtotal_sin_iva;
            $total_iva += $iva_monto;

            $items[] = [
                'producto_id'      => (int)$prod_id,
                'cantidad'         => $cant,
                'precio_unitario'  => $precio,
                'porcentaje_iva'   => $pct_iva,
                'subtotal_sin_iva' => $subtotal_sin_iva,
                'iva_monto'        => $iva_monto,
            ];
        }

        if (empty($items)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Debes agregar al menos un producto.'];
            header('Location: /facturacion/nueva');
            exit();
        }

        $descuento = (float)($_POST['descuento'] ?? 0);
        $recargo   = (float)($_POST['recargo'] ?? 0);
        $total     = ($subtotal + $total_iva) - $descuento + $recargo;

        $datos = [
            'numero_factura' => $_POST['numero_factura'] ?? Factura::siguienteNumero($_POST['tipo_documento'] ?? 'Factura'),
            'numero_control' => $_POST['numero_control'] ?? null,
            'cliente_id'     => (int)$_POST['cliente_id'],
            'fecha_factura'  => $_POST['fecha_factura'] ?? date('Y-m-d'),
            'metodo_pago'    => $_POST['metodo_pago'] ?? 'Efectivo',
            'estado'         => $_POST['estado'] ?? 'Pendiente',
            'observaciones'  => $_POST['observaciones'] ?? '',
            'usuario_id'     => $_SESSION['user_id'],
            'subtotal'       => $subtotal,
            'total_iva'      => $total_iva,
            'total'          => $total,
            'descuento'      => $descuento,
            'recargo'        => $recargo,
            'total_exento'   => $total_exento,
            'base_imponible' => $base_imponible,
            'tipo_documento' => $_POST['tipo_documento'] ?? 'Factura',
        ];

        $id = Factura::crear($datos, $items);
        $tipoMsg = ($datos['tipo_documento'] === 'Factura') ? 'Factura' : 'Nota de Entrega';
        $_SESSION['flash'] = ['type' => 'success', 'message' => "$tipoMsg " . $datos['numero_factura'] . " creada exitosamente."];
        header("Location: /facturacion/$id");
        exit();
    }

    public static function ver($id) {
        $factura = Factura::porId($id);
        if (!$factura) { header('Location: /facturacion'); exit(); }
        $items = Factura::detalle($id);
        $csrf_token = Auth::generateCSRF();
        include APP_PATH . '/views/layout/sidebar.php'; // Already included in ver.php, but Factura model might need it
        include APP_PATH . '/views/facturacion/ver.php';
    }

    public static function siguienteNumeroJson() {
        $tipo = $_GET['tipo'] ?? 'Factura';
        $numero = Factura::siguienteNumero($tipo);
        header('Content-Type: application/json');
        echo json_encode(['numero' => $numero]);
        exit();
    }

    public static function anular($id) {
        if (!Auth::validateCSRF($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token inválido.'];
            header("Location: /facturacion/$id");
            exit();
        }
        Factura::anular($id, $_SESSION['user_id']);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Factura anulada.'];
        header("Location: /facturacion/$id");
        exit();
    }

    public static function editar($id) {
        $factura = Factura::porId($id);
        if (!$factura) { header('Location: /facturacion'); exit(); }
        $items = Factura::detalle($id);
        $csrf_token = Auth::generateCSRF();
        include APP_PATH . '/views/facturacion/editar.php';
    }

    public static function actualizar($id) {
        if (!Auth::validateCSRF($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token inválido.'];
            header("Location: /facturacion/$id/editar");
            exit();
        }

        // Validar cliente
        if (empty($_POST['cliente_id'])) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Debes seleccionar un cliente.'];
            header("Location: /facturacion/$id/editar");
            exit();
        }

        // Parsear items del formulario
        $items = [];
        $productos_ids    = $_POST['producto_id'] ?? [];
        $cantidades       = $_POST['cantidad'] ?? [];
        $precios          = $_POST['precio_unitario'] ?? [];
        $pcts_iva         = $_POST['pct_iva'] ?? [];

        $subtotal = 0;
        $total_iva = 0;
        $total_exento = 0;
        $base_imponible = 0;

        foreach ($productos_ids as $i => $prod_id) {
            if (!$prod_id || !($cantidades[$i] ?? 0)) continue;
            $cant    = (float)$cantidades[$i];
            $precio  = (float)$precios[$i];
            $pct_iva = (float)($pcts_iva[$i] ?? 0);
            
            $subtotal_linea = $cant * $precio;
            $subtotal_sin_iva = $cant * ($precio / (1 + $pct_iva / 100));
            $iva_monto = $subtotal_linea - $subtotal_sin_iva;

            if ($pct_iva == 0) {
                $total_exento += $subtotal_linea;
            } else {
                $base_imponible += $subtotal_sin_iva;
            }

            $subtotal += $subtotal_sin_iva;
            $total_iva += $iva_monto;

            $items[] = [
                'producto_id'      => (int)$prod_id,
                'cantidad'         => $cant,
                'precio_unitario'  => $precio,
                'porcentaje_iva'   => $pct_iva,
                'subtotal_sin_iva' => $subtotal_sin_iva,
                'iva_monto'        => $iva_monto,
            ];
        }

        if (empty($items)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Debes agregar al menos un producto.'];
            header("Location: /facturacion/$id/editar");
            exit();
        }

        $descuento = (float)($_POST['descuento'] ?? 0);
        $recargo   = (float)($_POST['recargo'] ?? 0);
        $total     = ($subtotal + $total_iva) - $descuento + $recargo;

        $datos = [
            'cliente_id'     => (int)$_POST['cliente_id'],
            'fecha_factura'  => $_POST['fecha_factura'] ?? date('Y-m-d'),
            'metodo_pago'    => $_POST['metodo_pago'] ?? 'Efectivo',
            'estado'         => $_POST['estado'] ?? 'Pendiente',
            'observaciones'  => $_POST['observaciones'] ?? '',
            'usuario_id'     => $_SESSION['user_id'],
            'subtotal'       => $subtotal,
            'total_iva'      => $total_iva,
            'total'          => $total,
            'descuento'      => $descuento,
            'recargo'        => $recargo,
            'total_exento'   => $total_exento,
            'base_imponible' => $base_imponible,
            'tipo_documento' => $_POST['tipo_documento'] ?? 'Factura',
        ];

        Factura::actualizar($id, $datos, $items);
        
        $tipoMsg = ($datos['tipo_documento'] === 'Factura') ? 'Factura' : 'Nota de Entrega';
        $_SESSION['flash'] = ['type' => 'success', 'message' => "$tipoMsg modificada exitosamente."];
        header("Location: /facturacion/$id");
        exit();
    }

    public static function eliminar($id) {
        if (!Auth::validateCSRF($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token inválido.'];
            header("Location: /facturacion/$id");
            exit();
        }
        
        $factura = Factura::porId($id);
        if ($factura) {
            Factura::eliminar($id);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Factura eliminada permanentemente.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Factura no encontrada.'];
        }
        header("Location: /facturacion");
        exit();
    }
}
?>
