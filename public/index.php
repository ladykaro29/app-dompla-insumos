<?php
/**
 * DOMPLA CAMPO - Sistema Administrativo
 * Punto de entrada principal de la aplicación
 */

// Definir rutas base
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');

// Cargar .env antes que cualquier configuración
$_envFile = BASE_PATH . '/.env';
if (file_exists($_envFile)) {
    foreach (file($_envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $_line) {
        if ($_line[0] !== '#' && strpos($_line, '=') !== false) {
            [$_k, $_v] = explode('=', $_line, 2);
            $_k = trim($_k);
            $_v = trim($_v);
            putenv("$_k=$_v");
            $_ENV[$_k] = $_v;
            $_SERVER[$_k] = $_v;
        }
    }
}
unset($_envFile, $_line, $_k, $_v);

// Configuración de Reporte de Errores
if (getenv('APP_ENV') === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Cargar configuración de la aplicación
require_once CONFIG_PATH . '/app.php';
require_once CONFIG_PATH . '/database.php';
require_once CONFIG_PATH . '/constants.php';

// Autoloader - Cargar Helpers base
require_once APP_PATH . '/helpers/Database.php';
require_once APP_PATH . '/helpers/Auth.php';
require_once APP_PATH . '/helpers/Validation.php';
require_once APP_PATH . '/helpers/Utils.php';
if (file_exists(APP_PATH . '/helpers/WhatsApp.php')) require_once APP_PATH . '/helpers/WhatsApp.php';
if (file_exists(APP_PATH . '/helpers/AI.php'))       require_once APP_PATH . '/helpers/AI.php';

// Iniciar sesión segura
Auth::initSession();

// Routing simple
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace(['/dompla-admin', '/insumos'], '', $uri);
if ($uri === '') $uri = '/';

$method = $_SERVER['REQUEST_METHOD'];

// Cargar Controladores
require_once APP_PATH . '/controllers/AuthController.php';
require_once APP_PATH . '/controllers/DashboardController.php';
require_once APP_PATH . '/controllers/ClientesController.php';
require_once APP_PATH . '/controllers/InventarioController.php';
require_once APP_PATH . '/controllers/FacturacionController.php';
require_once APP_PATH . '/controllers/FinanzasController.php';
require_once APP_PATH . '/controllers/ChatController.php';
require_once APP_PATH . '/controllers/PublicController.php';

// Helper: requerir auth
function requireAuth() {
    if (!Auth::isLoggedIn()) {
        header('Location: /');
        exit();
    }
}

// ─── RUTAS ───────────────────────────────────────────────────────────────────

// Public Landing Page
if ($uri === '/' || $uri === '') {
    PublicController::landing();

// Auth
} elseif ($uri === '/login' && $method === 'GET') {
    AuthController::showLogin();

} elseif ($uri === '/login' && $method === 'POST') {
    AuthController::login();

} elseif ($uri === '/logout') {
    AuthController::logout();

// Dashboard
} elseif ($uri === '/api/categorias') {
    $db = Database::getConnection();
    $categorias = $db->query("SELECT id, nombre FROM categorias")->fetchAll();
    header('Content-Type: application/json');
    echo json_encode($categorias);

} elseif ($uri === '/dashboard') {
    requireAuth();
    DashboardController::index();

// ── CLIENTES ─────────────────────────────────────────────────────────────────
} elseif ($uri === '/clientes') {
    requireAuth();
    ClientesController::index();

} elseif ($uri === '/clientes/crear' && $method === 'GET') {
    requireAuth();
    ClientesController::crear();

} elseif ($uri === '/clientes/crear' && $method === 'POST') {
    requireAuth();
    ClientesController::guardar();

} elseif (preg_match('#^/clientes/(\d+)/editar$#', $uri, $m)) {
    requireAuth();
    if ($method === 'GET') ClientesController::editar((int)$m[1]);
    else ClientesController::actualizar((int)$m[1]);

} elseif (preg_match('#^/clientes/(\d+)/eliminar$#', $uri, $m) && $method === 'POST') {
    requireAuth();
    ClientesController::eliminar((int)$m[1]);

} elseif (preg_match('#^/clientes/(\d+)$#', $uri, $m)) {
    requireAuth();
    ClientesController::ver((int)$m[1]);

// ── INVENTARIO ────────────────────────────────────────────────────────────────
} elseif ($uri === '/inventario') {
    requireAuth();
    InventarioController::index();

} elseif ($uri === '/inventario/nuevo' && $method === 'GET') {
    requireAuth();
    InventarioController::nuevo();

} elseif ($uri === '/inventario/nuevo' && $method === 'POST') {
    requireAuth();
    InventarioController::guardar();

} elseif (preg_match('#^/inventario/(\d+)/editar$#', $uri, $m)) {
    requireAuth();
    if ($method === 'GET') InventarioController::editar((int)$m[1]);
    else InventarioController::actualizar((int)$m[1]);

} elseif (preg_match('#^/inventario/(\d+)/eliminar$#', $uri, $m) && $method === 'POST') {
    requireAuth();
    InventarioController::eliminar((int)$m[1]);

} elseif ($uri === '/inventario/categorias') {
    requireAuth();
    InventarioController::categorias();

} elseif ($uri === '/inventario/catalogo') {
    requireAuth();
    InventarioController::catalogo();

} elseif (preg_match('#^/inventario/(\d+)/ficha$#', $uri, $m)) {
    requireAuth();
    InventarioController::ficha((int)$m[1]);

} elseif ($uri === '/inventario/proveedores') {
    requireAuth();
    InventarioController::proveedores();

// ── FACTURACIÓN ───────────────────────────────────────────────────────────────
} elseif ($uri === '/facturacion') {
    requireAuth();
    FacturacionController::index();

} elseif ($uri === '/facturacion/nueva' && $method === 'GET') {
    requireAuth();
    FacturacionController::nueva();

} elseif ($uri === '/facturacion/nueva' && $method === 'POST') {
    requireAuth();
    FacturacionController::guardar();

} elseif (preg_match('#^/facturacion/(\d+)$#', $uri, $m)) {
    requireAuth();
    FacturacionController::ver((int)$m[1]);

} elseif (preg_match('#^/facturacion/(\d+)/editar$#', $uri, $m)) {
    requireAuth();
    if ($method === 'GET') FacturacionController::editar((int)$m[1]);
    else FacturacionController::actualizar((int)$m[1]);

} elseif (preg_match('#^/facturacion/(\d+)/anular$#', $uri, $m) && $method === 'POST') {
    requireAuth();
    FacturacionController::anular((int)$m[1]);

} elseif (preg_match('#^/facturacion/(\d+)/eliminar$#', $uri, $m) && $method === 'POST') {
    requireAuth();
    FacturacionController::eliminar((int)$m[1]);

// ── FINANZAS (GASTOS E INGRESOS) ──────────────────────────────────────────────
} elseif ($uri === '/finanzas') {
    requireAuth();
    FinanzasController::index();

} elseif ($uri === '/finanzas/nuevo' && $method === 'GET') {
    requireAuth();
    FinanzasController::nuevo();

} elseif ($uri === '/finanzas/nuevo' && $method === 'POST') {
    requireAuth();
    FinanzasController::guardar();

} elseif (preg_match('#^/finanzas/(\d+)/editar$#', $uri, $m)) {
    requireAuth();
    if ($method === 'GET') FinanzasController::editar((int)$m[1]);
    else FinanzasController::guardar();

} elseif (preg_match('#^/finanzas/(\d+)/eliminar$#', $uri, $m) && $method === 'POST') {
    requireAuth();
    FinanzasController::eliminar((int)$m[1]);

// Rutas del Asistente de IA (Chat)
} elseif ($uri === '/asesor-ia' && $method === 'GET') {
    requireAuth();
    ChatController::vistaInterno();

} elseif ($uri === '/api/chat/interno' && $method === 'POST') {
    requireAuth();
    ChatController::apiInterno();

} elseif ($uri === '/api/chat/publico' && $method === 'POST') {
    ChatController::apiPublico();

// API - Public endpoint para n8n / IA externa
} elseif ($uri === '/api/public/productos') {
    PublicController::apiProductos();

// API - para autocomplete (JSON)
} elseif ($uri === '/api/clientes/buscar') {
    requireAuth();
    ClientesController::buscarJson();

} elseif ($uri === '/api/productos/buscar') {
    requireAuth();
    InventarioController::buscarJson();

} elseif ($uri === '/api/facturacion/siguiente-numero') {
    requireAuth();
    FacturacionController::siguienteNumeroJson();

} elseif ($uri === '/migrate') {
    require_once BASE_PATH . '/migrate_db.php';

// 404
} else {
    http_response_code(404);
    echo "Página no encontrada: " . htmlspecialchars($uri);
}
?>
