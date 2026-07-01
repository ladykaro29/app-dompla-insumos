<?php
class Producto {
    public static function todos($busqueda = '', $categoria_id = '', $solo_critico = false, $proveedor_id = '') {
        $sql = "SELECT p.*, c.nombre as categoria_nombre, prov.nombre as proveedor_nombre
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.categoria_id
                LEFT JOIN proveedores prov ON prov.id = p.proveedor_id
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
        if ($proveedor_id) {
            $sql .= " AND p.proveedor_id = ?";
            $params[] = $proveedor_id;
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
        $sql = "INSERT INTO productos (codigo_barras, nombre, descripcion, categoria_id, precio_base, porcentaje_iva, precio_venta, costo_compra, margen_ganancia, stock_actual, stock_minimo, stock_maximo, unidad_medida, ubicacion, proveedor_id, numero_lote, fecha_vencimiento, imagen, tipo_ubicacion_stock)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        // Sanitización de campos numéricos y nulos
        $precio_base = (isset($datos['precio_base']) && $datos['precio_base'] !== '') ? (float)$datos['precio_base'] : 0;
        $porcentaje_iva = (isset($datos['porcentaje_iva']) && $datos['porcentaje_iva'] !== '') ? (float)$datos['porcentaje_iva'] : 0;
        $precio_venta = (isset($datos['precio_venta']) && $datos['precio_venta'] !== '') ? (float)$datos['precio_venta'] : 0;
        $stock_actual = (isset($datos['stock_actual']) && $datos['stock_actual'] !== '') ? (int)$datos['stock_actual'] : 0;
        $stock_minimo = (isset($datos['stock_minimo']) && $datos['stock_minimo'] !== '') ? (int)$datos['stock_minimo'] : 10;
        $stock_maximo = (isset($datos['stock_maximo']) && $datos['stock_maximo'] !== '') ? (int)$datos['stock_maximo'] : 100;

        Database::query($sql, [
            ($datos['codigo_barras'] ?: null),
            $datos['nombre'],
            ($datos['descripcion'] ?: null),
            ($datos['categoria_id'] ?: null),
            $precio_base,
            $porcentaje_iva,
            $precio_venta,
            ($datos['costo_compra'] ?: null),
            ($datos['margen_ganancia'] ?: null),
            $stock_actual,
            $stock_minimo,
            $stock_maximo,
            ($datos['unidad_medida'] ?: null),
            ($datos['ubicacion'] ?: null),
            ($datos['proveedor_id'] ?: null),
            ($datos['numero_lote'] ?: null),
            ($datos['fecha_vencimiento'] ?: null),
            ($datos['imagen'] ?: null),
            ($datos['tipo_ubicacion_stock'] ?? 'oficina'),
        ]);
        return Database::lastInsertId();
    }

    public static function actualizar($id, $datos) {
        $sql = "UPDATE productos SET codigo_barras=?, nombre=?, descripcion=?, categoria_id=?, precio_base=?, porcentaje_iva=?, precio_venta=?, costo_compra=?, margen_ganancia=?, stock_actual=?, stock_minimo=?, stock_maximo=?, unidad_medida=?, ubicacion=?, proveedor_id=?, numero_lote=?, fecha_vencimiento=?, imagen=?, tipo_ubicacion_stock=? WHERE id=?";
        
        // Sanitización de campos numéricos y nulos
        $precio_base = (isset($datos['precio_base']) && $datos['precio_base'] !== '') ? (float)$datos['precio_base'] : 0;
        $porcentaje_iva = (isset($datos['porcentaje_iva']) && $datos['porcentaje_iva'] !== '') ? (float)$datos['porcentaje_iva'] : 0;
        $precio_venta = (isset($datos['precio_venta']) && $datos['precio_venta'] !== '') ? (float)$datos['precio_venta'] : 0;
        $stock_actual = (isset($datos['stock_actual']) && $datos['stock_actual'] !== '') ? (int)$datos['stock_actual'] : 0;
        $stock_minimo = (isset($datos['stock_minimo']) && $datos['stock_minimo'] !== '') ? (int)$datos['stock_minimo'] : 10;
        $stock_maximo = (isset($datos['stock_maximo']) && $datos['stock_maximo'] !== '') ? (int)$datos['stock_maximo'] : 100;

        Database::query($sql, [
            ($datos['codigo_barras'] ?: null),
            $datos['nombre'],
            ($datos['descripcion'] ?: null),
            ($datos['categoria_id'] ?: null),
            $precio_base,
            $porcentaje_iva,
            $precio_venta,
            ($datos['costo_compra'] ?: null),
            ($datos['margen_ganancia'] ?: null),
            $stock_actual,
            $stock_minimo,
            $stock_maximo,
            ($datos['unidad_medida'] ?: null),
            ($datos['ubicacion'] ?: null),
            ($datos['proveedor_id'] ?: null),
            ($datos['numero_lote'] ?: null),
            ($datos['fecha_vencimiento'] ?: null),
            ($datos['imagen'] ?: null),
            ($datos['tipo_ubicacion_stock'] ?? 'oficina'),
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
            "SELECT id, nombre, precio_venta, stock_actual, unidad_medida, porcentaje_iva FROM productos WHERE activo=1 AND (nombre LIKE ? OR codigo_barras LIKE ?) LIMIT 10",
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
