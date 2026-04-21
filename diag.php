<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug: DOMPLA CAMPO System</h1>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Current Directory: " . getcwd() . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";

if (isset($_GET['sql'])) {
    require_once __DIR__ . '/public/index.php';
    try {
        $db = Database::getConnection();
        $stmt = $db->query($_GET['sql']);
        $results = $stmt->fetchAll();
        echo "<h3>Query Results:</h3><pre>" . json_encode($results, JSON_PRETTY_PRINT) . "</pre>";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Test extensions
echo "PDO Loaded: " . (extension_loaded('pdo') ? "YES" : "NO") . "<br>";
echo "PDO MySQL Loaded: " . (extension_loaded('pdo_mysql') ? "YES" : "NO") . "<br>";
echo "cURL Loaded: " . (extension_loaded('curl') ? "YES" : "NO") . "<br>";

// Test .env access
$envPath = __DIR__ . '/.env';
echo ".env exists: " . (file_exists($envPath) ? "YES" : "NO") . "<br>";
if (file_exists($envPath)) {
    echo ".env path: $envPath<br>";
    echo ".env permissions: " . substr(sprintf('%o', fileperms($envPath)), -4) . "<br>";
}

// Check public/
echo "public/ dir exists: " . (is_dir(__DIR__ . '/public') ? "YES" : "NO") . "<br>";
if (is_dir(__DIR__ . '/public')) {
    echo "public/ permissions: " . substr(sprintf('%o', fileperms(__DIR__ . '/public')), -4) . "<br>";
    echo "public/ is readable: " . (is_readable(__DIR__ . '/public') ? "YES" : "NO") . "<br>";
    $indexPath = __DIR__ . '/public/index.php';
    if (file_exists($indexPath)) {
        echo "public/index.php permissions: " . substr(sprintf('%o', fileperms($indexPath)), -4) . "<br>";
    } else {
        echo "public/index.php MISSING<br>";
    }
}

echo "<h3>Files in root:</h3>";
foreach (scandir(__DIR__) as $file) {
    echo $file . "<br>";
}

echo "<h3>Storage check:</h3>";
if (is_dir(__DIR__ . '/storage')) {
    echo "storage/ exists<br>";
    if (is_writable(__DIR__ . '/storage')) echo "storage/ is WRITABLE<br>"; else echo "storage/ is NOT writable<br>";
    if (is_dir(__DIR__ . '/storage/logs')) {
        echo "storage/logs/ exists<br>";
        if (is_writable(__DIR__ . '/storage/logs')) echo "storage/logs/ is WRITABLE<br>"; else echo "storage/logs/ is NOT writable<br>";
    } else {
        echo "storage/logs/ MISSING<br>";
    }
} else {
    echo "storage/ MISSING<br>";
}
echo "<h2>Testing Code Logic</h2>";
try {
    echo "Short array destructuring test... ";
    [$a, $b] = [1, 2];
    echo "OK ($a, $b)<br>";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "<br>";
}

if (isset($_GET['read']) && $_GET['read'] === 'error_log') {
    echo "<h3>Error Log Content (Last 50 lines):</h3>";
    $log_file = __DIR__ . '/error_log';
    if (file_exists($log_file)) {
        $lines = file($log_file);
        $last_lines = array_slice($lines, -50);
        echo "<pre>" . htmlspecialchars(implode("", $last_lines)) . "</pre>";
    } else {
        echo "Error log file not found.";
    }
}
echo "<h2>Done.</h2>";
?>
