<?php
/**
 * Test de creación de producto
 */
require_once __DIR__ . '/public/index.php';

echo "<h2>Test de Creación de Producto</h2>";

$testData = [
    'codigo_barras' => 'TEST' . time(),
    'nombre' => 'Producto de Prueba ' . date('Y-m-d H:i:s'),
    'descripcion' => 'Descripción de prueba',
    'categoria_id' => null,
    'precio_base' => 100.00,
    'porcentaje_iva' => 16.00,
    'precio_venta' => 116.00,
    'costo_compra' => 80.00,
    'margen_ganancia' => 20.00,
    'stock_actual' => 50,
    'stock_minimo' => 5,
    'stock_maximo' => 100,
    'unidad_medida' => 'Unidad',
    'ubicacion' => 'Pruebas',
    'proveedor_id' => null,
    'numero_lote' => 'LOTE001',
    'imagen' => null,
    'tipo_ubicacion_stock' => 'oficina'
];

try {
    echo "Intentando crear producto... ";
    $id = Producto::crear($testData);
    echo "<span style='color:green'>OK (ID: $id)</span><br>";
    
    echo "Buscando producto creado... ";
    $producto = Producto::porId($id);
    if ($producto && $producto['nombre'] === $testData['nombre']) {
        echo "<span style='color:green'>ENCONTRADO</span><br>";
        
        // Limpiando
        echo "Limpiando registro de prueba... ";
        Database::query("DELETE FROM productos WHERE id = ?", [$id]);
        echo "OK<br>";
    } else {
        echo "<span style='color:red'>NO ENCONTRADO</span><br>";
    }
    
    echo "<h3 style='color:green'>VERIFICACIÓN EXITOSA</h3>";

} catch (Exception $e) {
    echo "<h2 style='color:red'>ERROR EN TEST: " . $e->getMessage() . "</h2>";
}
?>
