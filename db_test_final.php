<?php
$host = 'localhost';
$db   = 'insumos_dompla';
$user = 'user_insumos_dompla';
$pass = 'i@Cm(5^[vz_-';

echo "<h1>Testing New Database Credentials</h1>";
echo "Trying Connection to $db with user $user...<br>";

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "<h2 style='color:green'>SUCCESS! Connected to $db</h2>";
    
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables: " . implode(", ", $tables);
    
} catch (PDOException $e) {
    echo "<h2 style='color:red'>FAILURE: " . $e->getMessage() . "</h2>";
    
    // Attempt with prefix
    $prefix = 'hch0akjjbhb7_';
    $prefixed_user = $prefix . $user;
    $prefixed_db = $prefix . $db;
    
    echo "Trying with prefix: $prefixed_db / $prefixed_user...<br>";
    try {
        $dsn2 = "mysql:host=$host;dbname=$prefixed_db;charset=utf8mb4";
        $pdo2 = new PDO($dsn2, $prefixed_user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        echo "<h2 style='color:green'>SUCCESS! Connected with prefix to $prefixed_db</h2>";
        
        $tables2 = $pdo2->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "Tables: " . implode(", ", $tables2);
        
        // Check if important tables are present to see if setup was run
        if (in_array($prefix.'usuarios', $tables2) || in_array('usuarios', $tables2)) {
             echo "<br><b>Schema is present.</b>";
        } else {
             echo "<br><b>Schema IS MISSING. Need to run setup.</b>";
        }

    } catch (PDOException $e2) {
        echo "<h2 style='color:red'>FAILURE WITH PREFIX: " . $e2->getMessage() . "</h2>";
    }
}
?>
