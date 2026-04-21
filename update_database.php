<?php
/**
 * Script de migración para actualizar la tabla de productos
 * Ejecutar desde el navegador o terminal para aplicar cambios faltantes.
 */

require_once __DIR__ . '/public/index.php'; // Cargar entorno y helpers

echo "<h2>Actualización de Base de Datos - DOMPLA CAMPO</h2>";

try {
    $db = Database::getConnection();
    
    // 1. Verificar si la columna 'foto' existe para renombrarla a 'imagen'
    $cols = $db->query("SHOW COLUMNS FROM productos")->fetchAll();
    $columnNames = array_column($cols, 'Field');
    
    if (in_array('foto', $columnNames)) {
        echo "Renombrando columna 'foto' a 'imagen'... ";
        $db->exec("ALTER TABLE productos CHANGE foto imagen VARCHAR(255)");
        echo "<span style='color:green'>OK</span><br>";
    } else {
        echo "La columna 'foto' no existe o ya fue renombrada.<br>";
    }
    
    // 2. Verificar si 'tipo_ubicacion_stock' existe
    if (!in_array('tipo_ubicacion_stock', $columnNames)) {
        echo "Agregando columna 'tipo_ubicacion_stock'... ";
        $db->exec("ALTER TABLE productos ADD tipo_ubicacion_stock VARCHAR(50) DEFAULT 'oficina' AFTER imagen");
        echo "<span style='color:green'>OK</span><br>";
    } else {
        echo "La columna 'tipo_ubicacion_stock' ya existe.<br>";
    }
    
    echo "<h3 style='color:green'>ACTUALIZACIÓN COMPLETADA EXITOSAMENTE</h3>";
    echo "Ya puedes intentar ingresar productos nuevamente.";

} catch (Exception $e) {
    echo "<h2 style='color:red'>ERROR: " . $e->getMessage() . "</h2>";
}
?>
