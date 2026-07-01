<?php
require_once APP_PATH . '/models/Producto.php';

class InventarioController {

    private static function procesarImagen($archivo) {
        if (empty($archivo) || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Error al subir la imagen.');
        }

        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($archivo['size'] > $maxSize) {
            throw new Exception('La imagen no puede superar 5MB.');
        }

        $tipos = ['image/jpeg', 'image/png', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $tipo = finfo_file($finfo, $archivo['tmp_name']);
        finfo_close($finfo);

        if (!in_array($tipo, $tipos)) {
            throw new Exception('Solo se permiten imágenes JPG, PNG y WebP.');
        }

        $dir = PUBLIC_PATH . '/images/productos';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = match($tipo) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        };

        $nombre = 'producto_' . time() . '_' . uniqid() . '.' . $ext;
        $ruta = $dir . '/' . $nombre;

        if (!move_uploaded_file($archivo['tmp_name'], $ruta)) {
            throw new Exception('Error al guardar la imagen.');
        }

        return '/images/productos/' . $nombre;
    }

    public static function index() {
        $busqueda     = $_GET['q'] ?? '';
        $categoria_id = (int)($_GET['categoria'] ?? 0);
        $proveedor_id = (int)($_GET['proveedor'] ?? 0);
        $solo_critico = isset($_GET['critico']);
        
        $productos   = Producto::todos($busqueda, $categoria_id ?: '', $solo_critico, $proveedor_id ?: '');
        $categorias  = Producto::categorias();
        $proveedores = Producto::proveedores();
        
        include APP_PATH . '/views/inventario/index.php';
    }

    public static function catalogo() {
        $busqueda     = $_GET['q'] ?? '';
        $categoria_id = (int)($_GET['categoria'] ?? 0);
        $proveedor_id = (int)($_GET['proveedor'] ?? 0);
        
        $productos   = Producto::todos($busqueda, $categoria_id ?: '', false, $proveedor_id ?: '');
        $categorias  = Producto::categorias();
        $proveedores = Producto::proveedores();
        
        include APP_PATH . '/views/inventario/catalogo.php';
    }

    public static function ficha($id) {
        $producto = Producto::porId($id);
        if (!$producto) { header('Location: /inventario/catalogo'); exit(); }

        // Obtener nombre del proveedor si existe
        if ($producto['proveedor_id']) {
            $proveedores = Producto::proveedores();
            foreach ($proveedores as $prov) {
                if ($prov['id'] == $producto['proveedor_id']) {
                    $producto['proveedor_nombre'] = $prov['nombre'];
                    break;
                }
            }
        }

        include APP_PATH . '/views/inventario/ficha.php';
    }

    public static function nuevo() {
        $categorias = Producto::categorias();
        $proveedores = Producto::proveedores();
        $csrf_token = Auth::generateCSRF();
        include APP_PATH . '/views/inventario/crear.php';
    }

    public static function guardar() {
        if (!Auth::validateCSRF($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token inválido.'];
            header('Location: /inventario/nuevo');
            exit();
        }
        if (empty(trim($_POST['nombre'] ?? ''))) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'El nombre del producto es obligatorio.'];
            header('Location: /inventario/nuevo');
            exit();
        }

        // Generar código único si está vacío
        if (empty(trim($_POST['codigo_barras'] ?? ''))) {
            $_POST['codigo_barras'] = 'PROD-' . strtoupper(substr(uniqid(), -6));
        }

        try {
            $imagen = self::procesarImagen($_FILES['imagen'] ?? []);
            if ($imagen) {
                $_POST['imagen'] = $imagen;
            }
        } catch (Exception $e) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => $e->getMessage()];
            header('Location: /inventario/nuevo');
            exit();
        }

        try {
            Producto::crear($_POST);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Producto registrado exitosamente.'];
            header('Location: /inventario');
            exit();
        } catch (Exception $e) {
            error_log("Error al crear producto: " . $e->getMessage());
            $_SESSION['flash'] = [
                'type' => 'error', 
                'message' => 'No se pudo guardar el producto. Detalle técnico: ' . $e->getMessage()
            ];
            header('Location: /inventario/nuevo');
            exit();
        }
    }

    public static function editar($id) {
        $producto    = Producto::porId($id);
        if (!$producto) { header('Location: /inventario'); exit(); }
        $categorias  = Producto::categorias();
        $proveedores = Producto::proveedores();
        $csrf_token  = Auth::generateCSRF();
        include APP_PATH . '/views/inventario/editar.php';
    }

    public static function actualizar($id) {
        if (!Auth::validateCSRF($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token inválido.'];
            header("Location: /inventario/$id/editar");
            exit();
        }

        // Generar código único si está vacío (al editar y borrar accidentalmente)
        if (empty(trim($_POST['codigo_barras'] ?? ''))) {
            $_POST['codigo_barras'] = 'PROD-' . strtoupper(substr(uniqid(), -6));
        }

        try {
            $imagen = self::procesarImagen($_FILES['imagen'] ?? []);
            if ($imagen) {
                $_POST['imagen'] = $imagen;
            }
        } catch (Exception $e) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => $e->getMessage()];
            header("Location: /inventario/$id/editar");
            exit();
        }

        try {
            Producto::actualizar($id, $_POST);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Producto actualizado.'];
            header('Location: /inventario');
            exit();
        } catch (Exception $e) {
            error_log("Error al actualizar producto: " . $e->getMessage());
            $_SESSION['flash'] = [
                'type' => 'error', 
                'message' => 'No se pudo actualizar el producto. Detalle técnico: ' . $e->getMessage()
            ];
            header("Location: /inventario/$id/editar");
            exit();
        }
    }

    public static function eliminar($id) {
        Producto::desactivar($id);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Producto desactivado.'];
        header('Location: /inventario');
        exit();
    }

    public static function categorias() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Auth::validateCSRF($_POST['csrf_token'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token inválido.'];
                header('Location: /inventario/categorias');
                exit();
            }
            $action = $_POST['action'] ?? '';
            if ($action === 'crear' && !empty(trim($_POST['nombre'] ?? ''))) {
                Categoria::crear(trim($_POST['nombre']), trim($_POST['descripcion'] ?? ''));
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Categoría creada.'];
            } elseif ($action === 'eliminar' && !empty($_POST['id'])) {
                Categoria::eliminar((int)$_POST['id']);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Categoría eliminada.'];
            }
            header('Location: /inventario/categorias');
            exit();
        }
        $categorias = Categoria::todas();
        $csrf_token = Auth::generateCSRF();
        include APP_PATH . '/views/inventario/categorias.php';
    }

    public static function proveedores() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Auth::validateCSRF($_POST['csrf_token'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token inválido.'];
                header('Location: /inventario/proveedores');
                exit();
            }
            $action = $_POST['action'] ?? '';
            if ($action === 'crear' && !empty(trim($_POST['nombre'] ?? ''))) {
                Proveedor::crear($_POST);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Proveedor registrado.'];
            } elseif ($action === 'eliminar' && !empty($_POST['id'])) {
                Proveedor::eliminar((int)$_POST['id']);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Proveedor desactivado.'];
            }
            header('Location: /inventario/proveedores');
            exit();
        }
        $proveedores = Proveedor::todos();
        $csrf_token  = Auth::generateCSRF();
        include APP_PATH . '/views/inventario/proveedores.php';
    }

    public static function buscarJson() {
        header('Content-Type: application/json');
        $q = $_GET['q'] ?? '';
        echo json_encode(Producto::buscarJson($q));
        exit();
    }
}
?>
