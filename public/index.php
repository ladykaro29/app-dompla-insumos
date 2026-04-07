<?php
/**
 * DOMPLA CAMPO - Sistema Administrativo
 * Punto de entrada principal de la aplicación
 */

// Habilitar error reporting en desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Definir rutas base
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');

// Cargar configuración de la aplicación
if (file_exists(CONFIG_PATH . '/app.php')) require_once CONFIG_PATH . '/app.php';
if (file_exists(CONFIG_PATH . '/database.php')) require_once CONFIG_PATH . '/database.php';
if (file_exists(CONFIG_PATH . '/constants.php')) require_once CONFIG_PATH . '/constants.php';

// Autoloader - Cargar Helpers base
require_once APP_PATH . '/helpers/Database.php';
require_once APP_PATH . '/helpers/Auth.php';
require_once APP_PATH . '/helpers/Validation.php';
require_once APP_PATH . '/helpers/Utils.php';

// Iniciar sesión segura
Auth::initSession();

// Routing simple
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Base URL cleanup for local dev or subfolder
$uri = str_replace('/dompla-admin', '', $uri);

// Cargar Controladores necesarios
require_once APP_PATH . '/controllers/AuthController.php';

// Rutas base
if ($uri === '/' || $uri === '') {
    AuthController::showLogin();
} elseif ($uri === '/login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    AuthController::login();
} elseif ($uri === '/logout') {
    AuthController::logout();
} elseif ($uri === '/dashboard') {
    if (Auth::isLoggedIn()) {
        include APP_PATH . '/views/dashboard/index.php';
    } else {
        header('Location: /');
        exit();
    }
} else {
    http_response_code(404);
    echo "Página no encontrada: " . htmlspecialchars($uri);
}
?>
