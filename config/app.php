<?php
/**
 * Configuración de la Aplicación
 */

define('APP_NAME', 'DOMPLA CAMPO');
define('APP_VERSION', '1.0.0');
define('APP_URL', getenv('APP_URL') ?: 'http://admin.domplacampo.com');
define('APP_ENV', getenv('APP_ENV') ?: 'development');

// Configuración de sesión
define('SESSION_LIFETIME', 86400 * 7); // 7 días
define('SESSION_TIMEOUT', 1800); // 30 minutos de inactividad

// Configuración de seguridad
define('BCRYPT_ROUNDS', 12);
define('JWT_SECRET', getenv('JWT_SECRET') ?: 'your-secret-key');

// Configuración de archivos
define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024); // 10 MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx']);

// Paths (using BASE_PATH defined in index.php)
if (!defined('STORAGE_PATH')) define('STORAGE_PATH', dirname(__DIR__) . '/storage');
define('UPLOAD_PATH', STORAGE_PATH . '/uploads/');
define('LOG_PATH', STORAGE_PATH . '/logs/');
?>
