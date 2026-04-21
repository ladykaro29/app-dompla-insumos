<?php
/**
 * Diagnostic script to identify 500 error causes
 * Access at: https://insumos.domplacampo.com/diag.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Diagnostic Report</h1>";
echo "<pre style='background: #f5f5f5; padding: 20px; font-family: monospace;'>";

// 1. Check base paths
$base_path = dirname(__DIR__);
echo "BASE_PATH: $base_path\n";
echo "APP_PATH: " . $base_path . "/app\n";
echo "CONFIG_PATH: " . $base_path . "/config\n";
echo "PUBLIC_PATH: " . $base_path . "/public\n\n";

// 2. Check if key directories exist
echo "=== Directory Checks ===\n";
$dirs = [
    'app' => $base_path . '/app',
    'config' => $base_path . '/config',
    'public' => $base_path . '/public',
];

foreach ($dirs as $name => $path) {
    echo "$name: " . (is_dir($path) ? "✓ EXISTS" : "✗ MISSING") . " ($path)\n";
}
echo "\n";

// 3. Check if critical files exist
echo "=== File Checks ===\n";
$files = [
    'config/app.php' => $base_path . '/config/app.php',
    'config/database.php' => $base_path . '/config/database.php',
    'config/constants.php' => $base_path . '/config/constants.php',
    'app/helpers/Database.php' => $base_path . '/app/helpers/Database.php',
    'app/helpers/Auth.php' => $base_path . '/app/helpers/Auth.php',
    'app/helpers/Validation.php' => $base_path . '/app/helpers/Validation.php',
    'app/helpers/Utils.php' => $base_path . '/app/helpers/Utils.php',
];

foreach ($files as $name => $path) {
    echo "$name: " . (file_exists($path) ? "✓ EXISTS" : "✗ MISSING") . "\n";
}
echo "\n";

// 4. Check .env file
echo "=== Environment Check ===\n";
$env_file = $base_path . '/.env';
if (file_exists($env_file)) {
    echo ".env: ✓ EXISTS\n";
    echo "Loading .env...\n";
    foreach (file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if ($line[0] !== '#' && strpos($line, '=') !== false) {
            [$k, $v] = explode('=', $line, 2);
            $k = trim($k);
            putenv("$k=" . trim($v));
        }
    }
    echo ".env loaded successfully\n";
} else {
    echo ".env: ✗ MISSING\n";
}
echo "\n";

// 5. Check environment variables
echo "=== Database Configuration ===\n";
echo "DB_HOST: " . (getenv('DB_HOST') ?: "NOT SET") . "\n";
echo "DB_NAME: " . (getenv('DB_NAME') ?: "NOT SET") . "\n";
echo "DB_USER: " . (getenv('DB_USER') ?: "NOT SET") . "\n";
echo "DB_PASS: " . (getenv('DB_PASS') ? "SET (hidden)" : "NOT SET") . "\n";
echo "\n";

// 6. Try to connect to database
echo "=== Database Connection Test ===\n";
try {
    $dsn = 'mysql:host=' . (getenv('DB_HOST') ?: 'localhost') . ';dbname=' . (getenv('DB_NAME') ?: 'insumos_dompla');
    $pdo = new PDO($dsn, getenv('DB_USER') ?: 'insumos_dompla', getenv('DB_PASS') ?: '');
    echo "✓ Database connection successful\n";
} catch (PDOException $e) {
    echo "✗ Database connection failed:\n";
    echo "Error: " . $e->getMessage() . "\n";
}
echo "\n";

// 7. Try to include config files
echo "=== Include Test ===\n";
try {
    echo "Including config/app.php...\n";
    require_once $base_path . '/config/app.php';
    echo "✓ config/app.php included\n";
} catch (Exception $e) {
    echo "✗ Error including config/app.php: " . $e->getMessage() . "\n";
}

echo "\n";
echo "=== Diagnostic Complete ===\n";
echo "</pre>";
?>
