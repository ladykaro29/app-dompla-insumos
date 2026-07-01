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

    public static function siguienteNumero($tipo = 'Factura') {
        $prefix = ($tipo === 'Factura') ? 'FAC-' : 'NOT-';
        $row = Database::fetchOne("SELECT MAX(CAST(SUBSTRING(numero_factura, 5) AS UNSIGNED)) as max_num FROM facturas WHERE numero_factura LIKE ?", [$prefix . '%']);
        $siguiente = ($row['max_num'] ?? 0) + 1;
        return $prefix . str_pad($siguiente, 6, '0', STR_PAD_LEFT);
    }

    public static function crear($datos, $items) {
        $db = Database::getConnection();
        try {
            $db->beginTransaction();

            $subtotal = $datos['subtotal'] ?? 0;
            $total_iva = $datos['total_iva'] ?? 0;
            $total = $datos['total'] ?? 0;

            $sql = "INSERT INTO facturas (numero_factura, numero_control, cliente_id, fecha_factura, subtotal, total_iva, total, metodo_pago, estado, usuario_id, observaciones, descuento, recargo, total_exento, base_imponible, tipo_documento)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            Database::query($sql, [
                $datos['numero_factura'],
                $datos['numero_control'] ?? null,
                $datos['cliente_id'],
                $datos['fecha_factura'],
                round($subtotal, 2),
                round($total_iva, 2),
                round($total, 2),
                $datos['metodo_pago'] ?? 'Efectivo',
                $datos['estado'] ?? 'Pendiente',
                $datos['usuario_id'],
                $datos['observaciones'] ?: null,
                round($datos['descuento'] ?? 0, 2),
                round($datos['recargo'] ?? 0, 2),
                round($datos['total_exento'] ?? 0, 2),
                round($datos['base_imponible'] ?? 0, 2),
                $datos['tipo_documento'] ?? 'Factura',
            ]);
            $factura_id = Database::lastInsertId();

            // Insertar detalle y descontar stock
            foreach ($items as $item) {
                Database::query(
                    "INSERT INTO detalle_facturas (factura_id, producto_id, cantidad, precio_unitario, porcentaje_iva, subtotal) VALUES (?, ?, ?, ?, ?, ?)",
                    [$factura_id, $item['producto_id'], $item['cantidad'], $item['precio_unitario'], $item['porcentaje_iva'] ?? 0, $item['subtotal_sin_iva'] + $item['iva_monto']]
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

            $db->commit();
            return $factura_id;
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function anular($id, $usuario_id) {
        $factura = self::porId($id);
        if (!$factura || $factura['estado'] === 'Anulada') return false;

        $db = Database::getConnection();
        try {
            $db->beginTransaction();

            // Devolver stock
            $items = self::detalle($id);
            foreach ($items as $item) {
                Database::query("UPDATE productos SET stock_actual = stock_actual + ? WHERE id = ?", [$item['cantidad'], $item['producto_id']]);
            }

            // Eliminar movimiento de caja si existía
            Database::query("DELETE FROM movimientos_caja WHERE factura_id = ?", [$id]);

            // Actualizar estado de la factura
            Database::query("UPDATE facturas SET estado='Anulada' WHERE id=?", [$id]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function actualizar($id, $datos, $items) {
        $db = Database::getConnection();
        try {
            $db->beginTransaction();

            $old_factura = self::porId($id);
            if (!$old_factura) {
                throw new Exception("Factura no encontrada.");
            }

            // Devolver stock anterior si no estaba anulada
            if ($old_factura['estado'] !== 'Anulada') {
                $old_items = self::detalle($id);
                foreach ($old_items as $item) {
                    Database::query("UPDATE productos SET stock_actual = stock_actual + ? WHERE id = ?", [$item['cantidad'], $item['producto_id']]);
                }
            }

            // Eliminar detalle_facturas antiguo
            Database::query("DELETE FROM detalle_facturas WHERE factura_id = ?", [$id]);

            // Actualizar tabla facturas
            $sql = "UPDATE facturas SET 
                        cliente_id = ?, 
                        fecha_factura = ?, 
                        subtotal = ?, 
                        total_iva = ?, 
                        total = ?, 
                        metodo_pago = ?, 
                        estado = ?, 
                        observaciones = ?, 
                        descuento = ?, 
                        recargo = ?, 
                        total_exento = ?, 
                        base_imponible = ?, 
                        tipo_documento = ? 
                    WHERE id = ?";
            
            Database::query($sql, [
                $datos['cliente_id'],
                $datos['fecha_factura'],
                round($datos['subtotal'], 2),
                round($datos['total_iva'], 2),
                round($datos['total'], 2),
                $datos['metodo_pago'] ?? 'Efectivo',
                $datos['estado'] ?? 'Pendiente',
                $datos['observaciones'] ?: null,
                round($datos['descuento'] ?? 0, 2),
                round($datos['recargo'] ?? 0, 2),
                round($datos['total_exento'] ?? 0, 2),
                round($datos['base_imponible'] ?? 0, 2),
                $datos['tipo_documento'] ?? 'Factura',
                $id
            ]);

            // Insertar nuevo detalle_facturas y descontar stock si el nuevo estado no es Anulada
            foreach ($items as $item) {
                Database::query(
                    "INSERT INTO detalle_facturas (factura_id, producto_id, cantidad, precio_unitario, porcentaje_iva, subtotal) VALUES (?, ?, ?, ?, ?, ?)",
                    [$id, $item['producto_id'], $item['cantidad'], $item['precio_unitario'], $item['porcentaje_iva'] ?? 0, $item['subtotal_sin_iva'] + $item['iva_monto']]
                );
                if (($datos['estado'] ?? 'Pendiente') !== 'Anulada') {
                    Database::query(
                        "UPDATE productos SET stock_actual = stock_actual - ? WHERE id = ?",
                        [$item['cantidad'], $item['producto_id']]
                    );
                }
            }

            // Manejar movimiento de caja
            Database::query("DELETE FROM movimientos_caja WHERE factura_id = ?", [$id]);
            if (($datos['estado'] ?? 'Pendiente') === 'Pagada') {
                Database::query(
                    "INSERT INTO movimientos_caja (fecha, tipo, concepto, monto, factura_id, usuario_id) VALUES (?, 'Ingreso', ?, ?, ?, ?)",
                    [$datos['fecha_factura'], 'Pago factura ' . $old_factura['numero_factura'], round($datos['total'], 2), $id, $datos['usuario_id']]
                );
            }

            $db->commit();
            return true;
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function eliminar($id) {
        $db = Database::getConnection();
        try {
            $db->beginTransaction();

            $factura = self::porId($id);
            if (!$factura) {
                return false;
            }

            // Devolver stock si no estaba anulada
            if ($factura['estado'] !== 'Anulada') {
                $items = self::detalle($id);
                foreach ($items as $item) {
                    Database::query("UPDATE productos SET stock_actual = stock_actual + ? WHERE id = ?", [$item['cantidad'], $item['producto_id']]);
                }
            }

            // Eliminar dependencias
            Database::query("DELETE FROM movimientos_caja WHERE factura_id = ?", [$id]);
            Database::query("DELETE FROM cuentas_por_cobrar WHERE factura_id = ?", [$id]);
            Database::query("DELETE FROM facturas WHERE id = ?", [$id]); // Cascades to detalle_facturas

            $db->commit();
            return true;
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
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
