<?php
// Load necessary classes directly or just DB
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';

$db = Database::getConnection();
$stmt = $db->query("SELECT id, codigo_barras FROM productos WHERE codigo_barras IS NULL OR codigo_barras = ''");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$updated = 0;
foreach ($productos as $p) {
    $nuevo_codigo = 'PROD-' . strtoupper(substr(uniqid(), -6));
    $updateStmt = $db->prepare("UPDATE productos SET codigo_barras = ? WHERE id = ?");
    $updateStmt->execute([$nuevo_codigo, $p['id']]);
    $updated++;
}

echo "Se actualizaron $updated productos vacios con nuevos codigos.\n";
