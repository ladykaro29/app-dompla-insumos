<?php
require_once APP_PATH . '/models/Finanza.php';
require_once APP_PATH . '/helpers/Utils.php';

class FinanzasController {
    
    public static function index() {
        $balance = Finanza::obtenerBalance();
        $transacciones = Finanza::listar();
        
        $pageTitle = 'Gastos e Ingresos';
        $pageSubtitle = 'Control financiero de la unidad';
        
        include APP_PATH . '/views/finanzas/index.php';
    }
    
    public static function nuevo() {
        $categorias = Finanza::obtenerCategorias();
        
        $pageTitle = 'Nuevo Registro';
        $pageSubtitle = 'Añadir un ingreso o gasto';
        
        include APP_PATH . '/views/finanzas/formulario.php';
    }
    
    public static function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /finanzas');
            exit;
        }
        
        $tipo = $_POST['tipo'] ?? '';
        $categoria_id = $_POST['categoria_id'] ?? null;
        $concepto = trim($_POST['concepto'] ?? '');
        $monto = floatval($_POST['monto'] ?? 0);
        $fecha = $_POST['fecha'] ?? date('Y-m-d');
        $observacion = trim($_POST['observacion'] ?? '');
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        
        if (empty($tipo) || empty($categoria_id) || empty($concepto) || $monto <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Por favor, complete todos los campos requeridos correctamente.'];
            header('Location: /finanzas/nuevo');
            exit;
        }
        
        $comprobantesRutas = [];
        
        // Manejar la subida de los comprobantes si existen
        if (isset($_FILES['comprobantes'])) {
            $uploadDir = PUBLIC_PATH . '/uploads/finanzas/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $totalArchivos = count($_FILES['comprobantes']['name']);
            // Limitar a un máximo de 5 imágenes
            $limiteArchivos = min($totalArchivos, 5);
            
            for ($i = 0; $i < $limiteArchivos; $i++) {
                if ($_FILES['comprobantes']['error'][$i] === UPLOAD_ERR_OK) {
                    $fileExtension = pathinfo($_FILES['comprobantes']['name'][$i], PATHINFO_EXTENSION);
                    $fileName = uniqid('comp_') . '_' . $i . '.' . $fileExtension;
                    $destination = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['comprobantes']['tmp_name'][$i], $destination)) {
                        $comprobantesRutas[] = '/uploads/finanzas/' . $fileName;
                    }
                }
            }
        }
        
        $comprobanteRuta = !empty($comprobantesRutas) ? json_encode($comprobantesRutas) : null;
        
        $datos = [
            'tipo' => $tipo,
            'categoria_id' => $categoria_id,
            'concepto' => $concepto,
            'monto' => $monto,
            'fecha' => $fecha,
            'observacion' => $observacion
        ];
        
        if ($comprobanteRuta !== null) {
            $datos['comprobante'] = $comprobanteRuta;
        }
        
        if ($id > 0) {
            Finanza::actualizar($id, $datos);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'El registro se ha actualizado correctamente.'];
        } else {
            Finanza::guardar($datos);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'El registro se ha guardado correctamente.'];
        }
        
        header('Location: /finanzas');
        exit;
    }
    
    public static function editar($id) {
        $registro = Finanza::obtenerPorId($id);
        if (!$registro) {
            header('Location: /finanzas');
            exit;
        }
        
        $categorias = Finanza::obtenerCategorias();
        $pageTitle = 'Editar Registro';
        $pageSubtitle = 'Actualizar movimiento financiero';
        
        include APP_PATH . '/views/finanzas/formulario.php';
    }
    
    public static function eliminar($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $registro = Finanza::obtenerPorId($id);
            if ($registro) {
                // Eliminar archivo comprobante si existe
                if (!empty($registro['comprobante'])) {
                    $archivoPath = PUBLIC_PATH . $registro['comprobante'];
                    if (file_exists($archivoPath)) {
                        unlink($archivoPath);
                    }
                }
                Finanza::eliminar($id);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Registro eliminado correctamente.'];
            }
        }
        header('Location: /finanzas');
        exit;
    }
}
?>
