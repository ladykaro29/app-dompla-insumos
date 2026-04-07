<?php
/**
 * Configuración de Base de Datos
 */

// Credenciales (usa .env en producción)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'dompla_admin_db');
define('DB_USER', getenv('DB_USER') ?: 'dompla_user');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Crear conexión PDO
try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Solo mostramos el error si estamos en entorno local
    if (defined('APP_ENV') && APP_ENV === 'development') {
        die('Error de conexión a BD: ' . $e->getMessage());
    } else {
        die('Error de conexión a la base de datos.');
    }
}
?>
