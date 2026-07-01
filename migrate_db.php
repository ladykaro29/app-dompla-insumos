<?php
/**
 * Migration script to apply database changes for Insumos Dompla
 */
require_once __DIR__ . '/app/helpers/Database.php';

// Cargar .env
$_envFile = __DIR__ . '/.env';
if (file_exists($_envFile)) {
    foreach (file($_envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $_line) {
        if ($_line[0] !== '#' && strpos($_line, '=') !== false) {
            [$_k, $_v] = explode('=', $_line, 2);
            $_k = trim($_k);
            $_v = trim($_v);
            putenv("$_k=$_v");
            $_ENV[$_k] = $_v;
            $_SERVER[$_k] = $_v;
        }
    }
}

echo "<h1>Actualización de Base de Datos - DOMPLA</h1>";

try {
    $db = Database::getConnection();
    
    $queries = [
        "ALTER TABLE facturas ADD COLUMN IF NOT EXISTS numero_control VARCHAR(50) AFTER numero_factura",
        "ALTER TABLE facturas ADD COLUMN IF NOT EXISTS descuento DECIMAL(12, 2) DEFAULT 0 AFTER observaciones",
        "ALTER TABLE facturas ADD COLUMN IF NOT EXISTS recargo DECIMAL(12, 2) DEFAULT 0 AFTER descuento",
        "ALTER TABLE facturas ADD COLUMN IF NOT EXISTS total_exento DECIMAL(12, 2) DEFAULT 0 AFTER recargo",
        "ALTER TABLE facturas ADD COLUMN IF NOT EXISTS base_imponible DECIMAL(12, 2) DEFAULT 0 AFTER total_exento",
        "ALTER TABLE facturas ADD COLUMN IF NOT EXISTS tipo_documento ENUM('Factura', 'Nota de Entrega') DEFAULT 'Factura' AFTER base_imponible",
        "ALTER TABLE detalle_facturas ADD COLUMN IF NOT EXISTS porcentaje_iva DECIMAL(5, 2) DEFAULT 16 AFTER precio_unitario",
        "CREATE TABLE IF NOT EXISTS categorias_finanzas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(100) NOT NULL,
            tipo ENUM('ingreso', 'gasto') NOT NULL
        )",
        "CREATE TABLE IF NOT EXISTS finanzas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tipo ENUM('ingreso', 'gasto') NOT NULL,
            categoria_id INT,
            concepto VARCHAR(255) NOT NULL,
            monto DECIMAL(12,2) NOT NULL,
            fecha DATE NOT NULL,
            comprobante TEXT NULL,
            observacion TEXT NULL,
            creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (categoria_id) REFERENCES categorias_finanzas(id) ON DELETE SET NULL
        )",
        "ALTER TABLE finanzas ADD COLUMN IF NOT EXISTS observacion TEXT NULL AFTER comprobante",
        "ALTER TABLE finanzas MODIFY COLUMN comprobante TEXT NULL",
        "INSERT INTO categorias_finanzas (nombre, tipo) SELECT 'Aporte Principal', 'ingreso' WHERE NOT EXISTS (SELECT 1 FROM categorias_finanzas WHERE nombre = 'Aporte Principal' AND tipo = 'ingreso')",
        "INSERT INTO categorias_finanzas (nombre, tipo) SELECT 'Servicios', 'gasto' WHERE NOT EXISTS (SELECT 1 FROM categorias_finanzas WHERE nombre = 'Servicios' AND tipo = 'gasto')",
        "INSERT INTO categorias_finanzas (nombre, tipo) SELECT 'Nómina', 'gasto' WHERE NOT EXISTS (SELECT 1 FROM categorias_finanzas WHERE nombre = 'Nómina' AND tipo = 'gasto')",
        "INSERT INTO categorias_finanzas (nombre, tipo) SELECT 'Suministros y Uniformes', 'gasto' WHERE NOT EXISTS (SELECT 1 FROM categorias_finanzas WHERE nombre = 'Suministros y Uniformes' AND tipo = 'gasto')"
    ];

    foreach ($queries as $sql) {
        try {
            Database::query($sql);
            echo "<p style='color:green'>[OK] " . htmlspecialchars($sql) . "</p>";
        } catch (Exception $e) {
            // IF NOT EXISTS is not standard for ADD COLUMN in all MySQL versions, so we handle error if already exists
            if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
                echo "<p style='color:blue'>[SALTADO] Columna ya existe: " . htmlspecialchars($sql) . "</p>";
            } else {
                echo "<p style='color:red'>[ERROR] " . htmlspecialchars($sql) . ": " . $e->getMessage() . "</p>";
            }
        }
    }

    echo "<h3>Migración completada exitosamente.</h3>";

} catch (Exception $e) {
    echo "<h2 style='color:red'>Error de conexión: " . $e->getMessage() . "</h2>";
}
