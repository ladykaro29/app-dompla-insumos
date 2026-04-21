<?php
class Producto {
    public static function todos($busqueda = '', $categoria_id = '', $solo_critico = false) {
        $sql = "SELECT p.*, c.nombre as categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.categoria_id
                WHERE p.activo = 1";
        $params = [];

        if ($busqueda) {
            $sql .= " AND (p.nombre LIKE ? OR p.codigo_barras LIKE ?)";
            $like = "%$busqueda%";
            $params = array_merge($params, [$like, $like]);
        }
        if ($categoria_id) {
            $sql .= " AND p.categoria_id = ?";
            $params[] = $categoria_id;
        }
        if ($solo_critico) {
            $sql .= " AND p.stock_actual <= p.stock_minimo";
        }
        $sql .= " ORDER BY p.nombre ASC";
        return Database::fetchAll($sql, $params);
    }

    public static function porId($id) {
        return Database::fetchOne(
            "SELECT p.*, c.nombre as categoria_nombre FROM productos p LEFT JOIN categorias c ON c.id = p.categoria_id WHERE p.id = ?",
            [$id]
        );
    }

    public static function crear($datos) {
        $sql = "INSERT INTO productos (codigo_barras, nombre, descripcion, categoria_id, precio_base, porcentaje_iva, precio_venta, costo_compra, margen_ganancia, stock_actual, stock_minimo, stock_maximo, unidad_medida, ubicacion, proveedor_id, numero_lote, imagen, tipo_ubicacion_stock)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        Database::query($sql, [
            $datos['codigo_barras'] ?: null,
            $datos['nombre'],
            $datos['descripcion'] ?: null,
            $datos['categoria_id'] ?: null,
            $datos['precio_base'] ?? 0,
            $datos['porcentaje_iva'] ?? 0,
            $datos['precio_venta'] ?? 0,
            $datos['costo_compra'] ?: null,
            $datos['margen_ganancia'] ?: null,
            $datos['stock_actual'] ?? 0,
            $datos['stock_minimo'] ?? 10,
            $datos['stock_maximo'] ?? 100,
            $datos['unidad_medida'] ?: null,
            $datos['ubicacion'] ?: null,
            $datos['proveedor_id'] ?: null,
            $datos['numero_lote'] ?: null,
            $datos['imagen'] ?: null,
            $datos['tipo_ubicacion_stock'] ?? 'oficina',
        ]);
        return Database::lastInsertId();
    }

    public static function actualizar($id, $datos) {
        $sql = "UPDATE productos SET codigo_barras=?, nombre=?, descripcion=?, categoria_id=?, precio_base=?, porcentaje_iva=?, precio_venta=?, costo_compra=?, margen_ganancia=?, stock_actual=?, stock_minimo=?, stock_maximo=?, unidad_medida=?, ubicacion=?, proveedor_id=?, numero_lote=?, imagen=?, tipo_ubicacion_stock=? WHERE id=?";
        Database::query($sql, [
            $datos['codigo_barras'] ?: null,
            $datos['nombre'],
            $datos['descripcion'] ?: null,
            $datos['categoria_id'] ?: null,
            $datos['precio_base'] ?? 0,
            $datos['porcentaje_iva'] ?? 0,
            $datos['precio_venta'] ?? 0,
            $datos['costo_compra'] ?: null,
            $datos['margen_ganancia'] ?: null,
            $datos['stock_actual'] ?? 0,
            $datos['stock_minimo'] ?? 10,
            $datos['stock_maximo'] ?? 100,
            $datos['unidad_medida'] ?: null,
            $datos['ubicacion'] ?: null,
            $datos['proveedor_id'] ?: null,
            $datos['numero_lote'] ?: null,
            $datos['imagen'] ?: null,
            $datos['tipo_ubicacion_stock'] ?? 'oficina',
            $id,
        ]);
    }

    public static function desactivar($id) {
        Database::query("UPDATE productos SET activo=0 WHERE id=?", [$id]);
    }

    public static function categorias() {
        return Database::fetchAll("SELECT * FROM categorias ORDER BY nombre ASC");
    }

    public static function proveedores() {
        return Database::fetchAll("SELECT * FROM proveedores WHERE estado='Activo' ORDER BY nombre ASC");
    }

    public static function stockCritico() {
        return Database::fetchOne("SELECT COUNT(*) as total FROM productos WHERE activo=1 AND stock_actual <= stock_minimo")['total'] ?? 0;
    }

    public static function buscarJson($q) {
        $like = "%$q%";
        return Database::fetchAll(
            "SELECT id, nombre, precio_venta, stock_actual, unidad_medida FROM productos WHERE activo=1 AND (nombre LIKE ? OR codigo_barras LIKE ?) LIMIT 10",
            [$like, $like]
        );
    }
}

class Categoria {
    public static function todas() {
        return Database::fetchAll("SELECT * FROM categorias ORDER BY nombre ASC");
    }
    public static function crear($nombre, $descripcion = '') {
        Database::query("INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)", [$nombre, $descripcion]);
        return Database::lastInsertId();
    }
    public static function eliminar($id) {
        Database::query("DELETE FROM categorias WHERE id=?", [$id]);
    }
}

class Proveedor {
    public static function todos() {
        return Database::fetchAll("SELECT * FROM proveedores ORDER BY nombre ASC");
    }
    public static function crear($datos) {
        Database::query(
            "INSERT INTO proveedores (nombre, ruc_nit, email, telefono, contacto_principal, ciudad, estado) VALUES (?, ?, ?, ?, ?, ?, 'Activo')",
            [$datos['nombre'], $datos['ruc_nit'] ?: null, $datos['email'] ?: null, $datos['telefono'] ?: null, $datos['contacto_principal'] ?: null, $datos['ciudad'] ?: null]
        );
        return Database::lastInsertId();
    }
    public static function eliminar($id) {
        Database::query("UPDATE proveedores SET estado='Inactivo' WHERE id=?", [$id]);
    }
}
?>
