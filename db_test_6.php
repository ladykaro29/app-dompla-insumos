<?php
$host = 'localhost';
$user_prefix = 'hch0akjjbhb7_';
$user_base = 'insumos_dompla';
$full_user = $user_prefix . $user_base;
$passwords = ['w@Gowx)xz{(b', 'j0z^,R;}Z8ej'];

echo "<h1>Testing with User Prefix hch0akjjbhb7_</h1>";

echo "Trying user: $full_user<br>";
foreach ($passwords as $pass) {
    echo "Testing with password starting with '" . substr($pass, 0, 2) . "...': ";
    try {
        $dsn = "mysql:host=$host;charset=utf8mb4";
        $pdo = new PDO($dsn, $full_user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        echo "<span style='color:green'>SUCCESS! The user $full_user exists!</span><br>";
        
        $dbs = $pdo->query("SHOW DATABASES")->fetchAll(PDO::FETCH_COLUMN);
        echo "Accessible databases: " . implode(", ", $dbs) . "<br>";
        
    } catch (PDOException $e) {
        echo "<span style='color:red'>FAILURE: " . $e->getMessage() . "</span><br>";
    }
}
?>
