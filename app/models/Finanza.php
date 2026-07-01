<?php
require_once APP_PATH . '/helpers/Database.php';

class Finanza {
    
    // Obtener todas las categorías (opcionalmente filtradas por tipo)
    public static function obtenerCategorias($tipo = null) {
        $db = Database::getConnection();
        if ($tipo) {
            $stmt = $db->prepare("SELECT * FROM categorias_finanzas WHERE tipo = ? ORDER BY nombre ASC");
            $stmt->execute([$tipo]);
        } else {
            $stmt = $db->prepare("SELECT * FROM categorias_finanzas ORDER BY tipo, nombre ASC");
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Obtener el balance general (Ingresos, Gastos, Saldo)
    public static function obtenerBalance() {
        $db = Database::getConnection();
        $stmt = $db->query("
            SELECT 
                COALESCE(SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE 0 END), 0) AS total_ingresos,
                COALESCE(SUM(CASE WHEN tipo = 'gasto' THEN monto ELSE 0 END), 0) AS total_gastos
            FROM finanzas
        ");
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        $res['saldo'] = $res['total_ingresos'] - $res['total_gastos'];
        return $res;
    }
    
    // Listar transacciones con detalles
    public static function listar() {
        $db = Database::getConnection();
        $stmt = $db->query("
            SELECT f.*, c.nombre AS categoria_nombre 
            FROM finanzas f 
            LEFT JOIN categorias_finanzas c ON f.categoria_id = c.id 
            ORDER BY f.fecha DESC, f.creado_en DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Guardar nueva transacción
    public static function guardar($datos) {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO finanzas (tipo, categoria_id, concepto, monto, fecha, comprobante, observacion) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $datos['tipo'],
            $datos['categoria_id'],
            $datos['concepto'],
            $datos['monto'],
            $datos['fecha'],
            $datos['comprobante'] ?? null,
            $datos['observacion'] ?? null
        ]);
        return $db->lastInsertId();
    }
    
    // Actualizar transacción existente
    public static function actualizar($id, $datos) {
        $db = Database::getConnection();
        
        if (isset($datos['comprobante'])) {
            $stmt = $db->prepare("
                UPDATE finanzas 
                SET tipo = ?, categoria_id = ?, concepto = ?, monto = ?, fecha = ?, comprobante = ?, observacion = ?
                WHERE id = ?
            ");
            return $stmt->execute([
                $datos['tipo'],
                $datos['categoria_id'],
                $datos['concepto'],
                $datos['monto'],
                $datos['fecha'],
                $datos['comprobante'],
                $datos['observacion'] ?? null,
                $id
            ]);
        } else {
            $stmt = $db->prepare("
                UPDATE finanzas 
                SET tipo = ?, categoria_id = ?, concepto = ?, monto = ?, fecha = ?, observacion = ?
                WHERE id = ?
            ");
            return $stmt->execute([
                $datos['tipo'],
                $datos['categoria_id'],
                $datos['concepto'],
                $datos['monto'],
                $datos['fecha'],
                $datos['observacion'] ?? null,
                $id
            ]);
        }
    }
    
    // Obtener una transacción por ID
    public static function obtenerPorId($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM finanzas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Eliminar transacción
    public static function eliminar($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM finanzas WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
