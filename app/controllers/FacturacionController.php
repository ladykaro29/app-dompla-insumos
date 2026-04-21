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

        foreach ($productos_ids as $i => $prod_id) {
            if (!$prod_id || !($cantidades[$i] ?? 0)) continue;
            $cant    = (float)$cantidades[$i];
            $precio  = (float)$precios[$i];
            $pct_iva = (float)($pcts_iva[$i] ?? 0);
            $subtotal_sin_iva = $cant * ($precio / (1 + $pct_iva / 100));
            $iva_monto = $cant * $precio - $subtotal_sin_iva;
            $items[] = [
                'producto_id'      => (int)$prod_id,
                'cantidad'         => $cant,
                'precio_unitario'  => $precio,
                'subtotal_sin_iva' => $subtotal_sin_iva,
                'iva_monto'        => $iva_monto,
            ];
        }

        if (empty($items)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Debes agregar al menos un producto.'];
            header('Location: /facturacion/nueva');
            exit();
        }

        $datos = [
            'numero_factura' => $_POST['numero_factura'] ?? Factura::siguienteNumero(),
            'cliente_id'     => (int)$_POST['cliente_id'],
            'fecha_factura'  => $_POST['fecha_factura'] ?? date('Y-m-d'),
            'metodo_pago'    => $_POST['metodo_pago'] ?? 'Efectivo',
            'estado'         => $_POST['estado'] ?? 'Pendiente',
            'observaciones'  => $_POST['observaciones'] ?? '',
            'usuario_id'     => $_SESSION['user_id'],
        ];

        $id = Factura::crear($datos, $items);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Factura ' . $datos['numero_factura'] . ' creada exitosamente.'];
        header("Location: /facturacion/$id");
        exit();
    }

    public static function ver($id) {
        $factura = Factura::porId($id);
        if (!$factura) { header('Location: /facturacion'); exit(); }
        $items = Factura::detalle($id);
        $csrf_token = Auth::generateCSRF();
        include APP_PATH . '/views/facturacion/ver.php';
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
}
?>
