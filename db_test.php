<?php
// Cargar .env manualmente para testing
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if ($line[0] !== '#' && strpos($line, '=') !== false) {
            [$k, $v] = explode('=', $line, 2);
            $k = trim($k);
            $v = trim($v);
            $_ENV[$k] = $v;
        }
    }
}

$host = $_ENV['DB_HOST'] ?? 'localhost';
$db   = $_ENV['DB_NAME'] ?? 'not_set';
$user = $_ENV['DB_USER'] ?? 'not_set';
$pass = $_ENV['DB_PASS'] ?? 'not_set';

echo "<h1>Database Connection Test</h1>";
echo "Host: $host<br>";
echo "DB: $db<br>";
echo "User: $user<br>";

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "<h2 style='color:green'>SUCCESS: Connected to database!</h2>";
    
    // Test a table
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found: " . implode(", ", $tables);
    
} catch (PDOException $e) {
    echo "<h2 style='color:red'>FAILURE: " . $e->getMessage() . "</h2>";
    echo "Error Code: " . $e->getCode();
}
?>
