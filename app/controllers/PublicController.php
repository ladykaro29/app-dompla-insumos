<?php

require_once APP_PATH . '/models/Producto.php';

class PublicController {
    public static function landing() {
        // Cargar la vista de la landing page pública
        require_once APP_PATH . '/views/public/landing.php';
    }

    public static function apiProductos() {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *'); // Permitir acceso desde n8n
        
        // Verificación de seguridad mediante API KEY
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';
        $expectedKey = getenv('N8N_API_KEY');
        
        if (empty($expectedKey) || $authHeader !== "Bearer " . $expectedKey) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado. Token inválido o ausente.']);
            exit;
        }
        
        $busqueda = $_GET['q'] ?? '';
        
        $productos = Producto::todos($busqueda);
        
        // Filtrar datos para no enviar información confidencial (costos, stock exacto, etc)
        $resultado = array_map(function($p) {
            return [
                'id' => $p['id'],
                'nombre' => $p['nombre'],
                'descripcion' => $p['descripcion'],
                'categoria' => $p['categoria_nombre'] ?? 'General',
                'precio' => $p['precio_venta'],
                'unidad' => $p['unidad_medida'],
                'disponibilidad' => $p['stock_actual'] > 0 ? 'Disponible' : 'Agotado',
                'proveedor' => $p['proveedor_nombre'] ?? 'Sin asignar'
            ];
        }, $productos);

        echo json_encode($resultado);
    }
}
