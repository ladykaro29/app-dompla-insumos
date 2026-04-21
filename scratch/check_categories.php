<?php
require_once __DIR__ . '/public/index.php'; // To get everything initialized

$db = Database::getConnection();
$stmt = $db->query("SELECT id, nombre FROM categorias");
$categorias = $stmt->fetchAll();

echo json_encode($categorias, JSON_PRETTY_PRINT);
