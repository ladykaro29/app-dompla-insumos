<?php
class Factura {
    public static function todas($busqueda = '', $estado = '', $limit = 50) {
        $sql = "SELECT f.*, c.nombre_completo as cliente_nombre
                FROM facturas f
                LEFT JOIN clientes c ON c.id = f.cliente_id
                WHERE 1=1";
        $params = [];
        if ($busqueda) {
            $like = "%$busqueda%";
            $sql .= " AND (f.numero_factura LIKE ? OR c.nombre_completo LIKE ?)";
            $params = array_merge($params, [$like, $like]);
        }
        if ($estado) {
            $sql .= " AND f.estado = ?";
            $params[] = $estado;
        }
        $sql .= " ORDER BY f.fecha_creacion DESC LIMIT ?";
        $params[] = $limit;
        return Database::fetchAll($sql, $params);
    }

    public static function porId($id) {
        return Database::fetchOne(
            "SELECT f.*, c.nombre_completo as cliente_nombre, c.ruc_nit, c.telefono, c.email as cliente_email, c.direccion as cliente_direccion
             FROM facturas f LEFT JOIN clientes c ON c.id = f.cliente_id WHERE f.id = ?",
            [$id]
        );
    }

    public static function detalle($factura_id) {
        return Database::fetchAll(
            "SELECT df.*, p.nombre as producto_nombre, p.unidad_medida FROM detalle_facturas df LEFT JOIN productos p ON p.id = df.producto_id WHERE df.factura_id = ?",
            [$factura_id]
        );
    }

    public static function siguienteNumero() {
        $row = Database::fetchOne("SELECT MAX(CAST(SUBSTRING(numero_factura, 5) AS UNSIGNED)) as max_num FROM facturas WHERE numero_factura LIKE 'FAC-%'");
        $siguiente = ($row['max_num'] ?? 0) + 1;
        return 'FAC-' . str_pad($siguiente, 6, '0', STR_PAD_LEFT);
    }

    public static function crear($datos, $items) {
        // Calcular totales
        $subtotal = 0;
        $total_iva = 0;
        foreach ($items as $item) {
            $subtotal += $item['subtotal_sin_iva'];
            $total_iva += $item['iva_monto'];
        }
        $total = $subtotal + $total_iva;

        $sql = "INSERT INTO facturas (numero_factura, cliente_id, fecha_factura, subtotal, total_iva, total, metodo_pago, estado, usuario_id, observaciones)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        Database::query($sql, [
            $datos['numero_factura'],
            $datos['cliente_id'],
            $datos['fecha_factura'],
            round($subtotal, 2),
            round($total_iva, 2),
            round($total, 2),
            $datos['metodo_pago'] ?? 'Efectivo',
            $datos['estado'] ?? 'Pendiente',
            $datos['usuario_id'],
            $datos['observaciones'] ?: null,
        ]);
        $factura_id = Database::lastInsertId();

        // Insertar detalle y descontar stock
        foreach ($items as $item) {
            Database::query(
                "INSERT INTO detalle_facturas (factura_id, producto_id, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)",
                [$factura_id, $item['producto_id'], $item['cantidad'], $item['precio_unitario'], $item['subtotal_sin_iva'] + $item['iva_monto']]
            );
            Database::query(
                "UPDATE productos SET stock_actual = stock_actual - ? WHERE id = ?",
                [$item['cantidad'], $item['producto_id']]
            );
        }

        // Si está pagada, registrar movimiento de caja
        if (($datos['estado'] ?? 'Pendiente') === 'Pagada') {
            Database::query(
                "INSERT INTO movimientos_caja (fecha, tipo, concepto, monto, factura_id, usuario_id) VALUES (?, 'Ingreso', ?, ?, ?, ?)",
                [$datos['fecha_factura'], 'Pago factura ' . $datos['numero_factura'], round($total, 2), $factura_id, $datos['usuario_id']]
            );
        }

        return $factura_id;
    }

    public static function anular($id, $usuario_id) {
        $factura = self::porId($id);
        if (!$factura || $factura['estado'] === 'Anulada') return false;

        // Devolver stock
        $items = self::detalle($id);
        foreach ($items as $item) {
            Database::query("UPDATE productos SET stock_actual = stock_actual + ? WHERE id = ?", [$item['cantidad'], $item['producto_id']]);
        }

        Database::query("UPDATE facturas SET estado='Anulada' WHERE id=?", [$id]);
        return true;
    }

    // Estadísticas para el dashboard
    public static function ventasMes() {
        return Database::fetchOne(
            "SELECT COALESCE(SUM(total), 0) as total, COUNT(*) as cantidad FROM facturas WHERE estado != 'Anulada' AND MONTH(fecha_factura) = MONTH(CURDATE()) AND YEAR(fecha_factura) = YEAR(CURDATE())"
        );
    }

    public static function ventasMesAnterior() {
        return Database::fetchOne(
            "SELECT COALESCE(SUM(total), 0) as total FROM facturas WHERE estado != 'Anulada' AND MONTH(fecha_factura) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND YEAR(fecha_factura) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))"
        )['total'] ?? 0;
    }

    public static function pendientesCobro() {
        return Database::fetchOne(
            "SELECT COALESCE(SUM(total), 0) as total, COUNT(*) as cantidad FROM facturas WHERE estado = 'Pendiente'"
        );
    }

    public static function ventasUltimos6Meses() {
        $rows = Database::fetchAll(
            "SELECT DATE_FORMAT(fecha_factura, '%Y-%m') as mes,
                    DATE_FORMAT(fecha_factura, '%b') as mes_corto,
                    COALESCE(SUM(total), 0) as total,
                    COUNT(*) as cantidad
             FROM facturas
             WHERE estado != 'Anulada'
               AND fecha_factura >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             GROUP BY DATE_FORMAT(fecha_factura, '%Y-%m'), DATE_FORMAT(fecha_factura, '%b')
             ORDER BY mes ASC"
        );
        // Garantizar los 6 meses incluso sin ventas
        $result = [];
        for ($i = 5; $i >= 0; $i--) {
            $key   = date('Y-m', strtotime("-$i months"));
            $label = date('M', strtotime("-$i months"));
            $result[$key] = ['mes' => $key, 'mes_corto' => $label, 'total' => 0, 'cantidad' => 0];
        }
        foreach ($rows as $r) {
            if (isset($result[$r['mes']])) {
                $result[$r['mes']] = $r;
            }
        }
        return array_values($result);
    }

    public static function ultimasFacturas($limit = 5) {
        return Database::fetchAll(
            "SELECT f.id, f.numero_factura, f.total, f.estado, f.fecha_factura, c.nombre_completo as cliente FROM facturas f LEFT JOIN clientes c ON c.id = f.cliente_id ORDER BY f.fecha_creacion DESC LIMIT ?",
            [$limit]
        );
    }
}
?>
