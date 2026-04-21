<?php
class Cliente {
    public static function todos($busqueda = '', $estado = '') {
        $sql = "SELECT * FROM clientes WHERE 1=1";
        $params = [];
        if ($busqueda) {
            $sql .= " AND (nombre_completo LIKE ? OR ruc_nit LIKE ? OR telefono LIKE ?)";
            $like = "%$busqueda%";
            $params = array_merge($params, [$like, $like, $like]);
        }
        if ($estado) {
            $sql .= " AND estado = ?";
            $params[] = $estado;
        }
        $sql .= " ORDER BY nombre_completo ASC";
        return Database::fetchAll($sql, $params);
    }

    public static function porId($id) {
        return Database::fetchOne("SELECT * FROM clientes WHERE id = ?", [$id]);
    }

    public static function crear($datos) {
        $sql = "INSERT INTO clientes (nombre_completo, ruc_nit, email, telefono, telefono_alternativo, tipo_cliente, limite_credito, direccion, ciudad, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        Database::query($sql, [
            $datos['nombre_completo'],
            $datos['ruc_nit'] ?: null,
            $datos['email'] ?: null,
            $datos['telefono'] ?: null,
            $datos['telefono_alternativo'] ?: null,
            $datos['tipo_cliente'] ?? 'Minorista',
            $datos['limite_credito'] ?? 0,
            $datos['direccion'] ?: null,
            $datos['ciudad'] ?: null,
            $datos['estado'] ?? 'Activo',
        ]);
        return Database::lastInsertId();
    }

    public static function actualizar($id, $datos) {
        $sql = "UPDATE clientes SET nombre_completo=?, ruc_nit=?, email=?, telefono=?,
                telefono_alternativo=?, tipo_cliente=?, limite_credito=?, direccion=?, ciudad=?, estado=?
                WHERE id=?";
        Database::query($sql, [
            $datos['nombre_completo'],
            $datos['ruc_nit'] ?: null,
            $datos['email'] ?: null,
            $datos['telefono'] ?: null,
            $datos['telefono_alternativo'] ?: null,
            $datos['tipo_cliente'] ?? 'Minorista',
            $datos['limite_credito'] ?? 0,
            $datos['direccion'] ?: null,
            $datos['ciudad'] ?: null,
            $datos['estado'] ?? 'Activo',
            $id,
        ]);
    }

    public static function eliminar($id) {
        Database::query("UPDATE clientes SET estado='Inactivo' WHERE id=?", [$id]);
    }

    public static function buscarJson($q) {
        $like = "%$q%";
        return Database::fetchAll(
            "SELECT id, nombre_completo, ruc_nit, telefono FROM clientes WHERE estado='Activo' AND (nombre_completo LIKE ? OR ruc_nit LIKE ?) LIMIT 10",
            [$like, $like]
        );
    }

    public static function totalActivos() {
        return Database::fetchOne("SELECT COUNT(*) as total FROM clientes WHERE estado='Activo'")['total'] ?? 0;
    }
}
?>
