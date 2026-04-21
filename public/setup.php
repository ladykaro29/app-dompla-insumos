<?php
// Setup script - DELETE THIS FILE after running
if (!isset($_GET['token']) || $_GET['token'] !== 'dompla2024setup') {
    die('Acceso denegado');
}

define('BASE_PATH', dirname(__DIR__));
$envFile = BASE_PATH . '/.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if ($line[0] !== '#' && strpos($line, '=') !== false) {
            [$k, $v] = explode('=', $line, 2);
            putenv(trim($k) . '=' . trim($v));
        }
    }
}

try {
    $pdo = new PDO(
        'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4',
        getenv('DB_USER'), getenv('DB_PASS'),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('DB Error: ' . $e->getMessage());
}

echo "<pre>";

// Import schema
$sql = file_get_contents(BASE_PATH . '/database/schema.sql');
foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
    try {
        $pdo->exec($stmt);
        echo "OK: " . substr($stmt, 0, 70) . "\n";
    } catch (PDOException $e) {
        echo "SKIP: " . $e->getMessage() . "\n";
    }
}

// Create admin role and user
$hash = password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 12]);
try {
    $pdo->exec("INSERT IGNORE INTO roles (id, nombre, descripcion) VALUES (1, 'admin', 'Administrador del sistema')");
    $stmt = $pdo->prepare("INSERT IGNORE INTO usuarios (nombre_completo, email, contraseña, rol_id, estado) VALUES (?, ?, ?, 1, 'Activo')");
    $stmt->execute(['Admin Principal', 'admin@domplacampo.com', $hash]);
    echo "\nADMIN CREADO:\n  Email: admin@domplacampo.com\n  Clave: admin123\n";
} catch (PDOException $e) {
    echo "Error admin: " . $e->getMessage() . "\n";
}

echo "\nSETUP COMPLETO. Elimina /public/setup.php del servidor.";
echo "</pre>";
?>
