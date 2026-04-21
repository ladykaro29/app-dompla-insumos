<?php
require_once APP_PATH . '/models/Cliente.php';

class ClientesController {

    public static function index() {
        $busqueda = $_GET['q'] ?? '';
        $estado   = $_GET['estado'] ?? '';
        $clientes = Cliente::todos($busqueda, $estado);
        include APP_PATH . '/views/clientes/index.php';
    }

    public static function crear() {
        $csrf_token = Auth::generateCSRF();
        include APP_PATH . '/views/clientes/crear.php';
    }

    public static function guardar() {
        if (!Auth::validateCSRF($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token inválido. Intente de nuevo.'];
            header('Location: /clientes/crear');
            exit();
        }

        $errors = [];
        $nombre = trim($_POST['nombre_completo'] ?? '');
        if (!$nombre) $errors[] = 'El nombre es obligatorio.';

        if ($errors) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => implode(' ', $errors)];
            header('Location: /clientes/crear');
            exit();
        }

        Cliente::crear($_POST);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Cliente creado exitosamente.'];
        header('Location: /clientes');
        exit();
    }

    public static function editar($id) {
        $cliente = Cliente::porId($id);
        if (!$cliente) { header('Location: /clientes'); exit(); }
        $csrf_token = Auth::generateCSRF();
        include APP_PATH . '/views/clientes/editar.php';
    }

    public static function actualizar($id) {
        if (!Auth::validateCSRF($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token inválido.'];
            header("Location: /clientes/$id/editar");
            exit();
        }

        $nombre = trim($_POST['nombre_completo'] ?? '');
        if (!$nombre) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'El nombre es obligatorio.'];
            header("Location: /clientes/$id/editar");
            exit();
        }

        Cliente::actualizar($id, $_POST);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Cliente actualizado.'];
        header('Location: /clientes');
        exit();
    }

    public static function ver($id) {
        $cliente = Cliente::porId($id);
        if (!$cliente) { header('Location: /clientes'); exit(); }
        // Obtener facturas del cliente
        $facturas = Database::fetchAll(
            "SELECT * FROM facturas WHERE cliente_id = ? ORDER BY fecha_factura DESC LIMIT 20",
            [$id]
        );
        include APP_PATH . '/views/clientes/ver.php';
    }

    public static function eliminar($id) {
        Cliente::eliminar($id);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Cliente desactivado.'];
        header('Location: /clientes');
        exit();
    }

    public static function buscarJson() {
        header('Content-Type: application/json');
        $q = $_GET['q'] ?? '';
        echo json_encode(Cliente::buscarJson($q));
        exit();
    }
}
?>
