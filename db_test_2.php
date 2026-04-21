<?php
$host = 'localhost';
$db   = 'insumos_dompla';
$user = 'insumos_dompla';
$pass = 'j0z^,R;}Z8ej'; // Probando la contraseña que el usuario envió

echo "<h1>Trying with user provided password</h1>";

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "<h2 style='color:green'>SUCCESS! The password j0z^,R;}Z8ej works for the DB.</h2>";
} catch (PDOException $e) {
    echo "<h2 style='color:red'>FAILURE: " . $e->getMessage() . "</h2>";
}
?>
