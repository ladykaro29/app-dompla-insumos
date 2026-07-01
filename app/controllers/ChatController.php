<?php
require_once APP_PATH . '/models/Producto.php';

class ChatController {

    private static function callOpenAI($messages, $temperature = 0.7) {
        $apiKey = getenv('OPENAI_API_KEY');
        
        if (!$apiKey || $apiKey === 'sk-your-key-here') {
            return "Error: Clave de API de OpenAI no configurada en el servidor.";
        }

        $url = 'https://api.openai.com/v1/chat/completions';
        
        $data = [
            'model' => 'gpt-3.5-turbo',
            'messages' => $messages,
            'temperature' => $temperature
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 400) {
            error_log("OpenAI API Error: " . $response);
            return "Error al comunicarse con el asistente. Por favor, intenta de nuevo más tarde.";
        }

        $result = json_decode($response, true);
        return $result['choices'][0]['message']['content'] ?? "Sin respuesta válida.";
    }

    public static function apiInterno() {
        header('Content-Type: application/json');
        
        // Verifica que la solicitud sea POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['error' => 'Método no permitido']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $userMessage = $input['message'] ?? '';

        if (empty(trim($userMessage))) {
            echo json_encode(['error' => 'Mensaje vacío']);
            return;
        }

        $systemPrompt = "Eres el Asesor Jefe Técnico y Comercial de Dompla Insumos. Tu objetivo es ayudar al vendedor interno de la empresa a cerrar ventas con productores agrícolas. 
El vendedor te compartirá transcripciones de chats (ej. WhatsApp). 
Debes analizar la solicitud del cliente, identificar las plagas/enfermedades, recomendar productos de nuestro portafolio (Fungicidas, Bioestimulantes, Fertilizantes, Semillas, etc.) o alternativas si algo falta. 
También, proporciona siempre un 'Borrador de respuesta' profesional, claro y persuasivo que el vendedor pueda copiar y pegar directamente para responder al cliente.";

        // Obtener inventario de la base de datos
        $productos = Producto::todos();
        $inventarioTexto = "\n\n--- CATÁLOGO ACTUAL DE DOMPLA INSUMOS ---\n";
        foreach ($productos as $p) {
            $inventarioTexto .= "- " . $p['nombre'] . " | Precio: $" . number_format($p['precio_venta'], 2) . " | Stock: " . $p['stock_actual'] . " " . $p['unidad_medida'] . " | Ficha URL: /inventario/" . $p['id'] . "/editar\n";
        }
        $systemPrompt .= $inventarioTexto . "\n(Usa estrictamente estos productos para tus recomendaciones. Si el stock es 0, ofrece alternativas. MUY IMPORTANTE: Cada vez que menciones o recomiendes un producto de la lista, conviértelo en un enlace Markdown usando su 'Ficha URL', por ejemplo: [Nombre del Producto](/inventario/ID/editar) ).";


        // Historial opcional si se quiere mantener contexto
        $history = $input['history'] ?? [];
        
        $messages = [];
        $messages[] = ['role' => 'system', 'content' => $systemPrompt];
        
        foreach ($history as $msg) {
            $messages[] = ['role' => $msg['role'], 'content' => $msg['content']];
        }
        
        $messages[] = ['role' => 'user', 'content' => $userMessage];

        $response = self::callOpenAI($messages, 0.7);

        echo json_encode(['reply' => $response]);
    }

    public static function apiPublico() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['error' => 'Método no permitido']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $userMessage = $input['message'] ?? '';

        if (empty(trim($userMessage))) {
            echo json_encode(['error' => 'Mensaje vacío']);
            return;
        }

        $systemPrompt = "Eres el Asistente Virtual de Dompla Insumos. Tu estilo es amigable, persuasivo, directo y natural. 
Tu trabajo es atender a productores agrícolas, recomendarles productos de nuestro catálogo basándote en sus problemas o necesidades (ej. plagas, nutrición, etc.) y guiarlos a la compra.
REGLAS:
- Sé conciso y al grano. No uses respuestas largas ni robóticas.
- Utiliza emojis relacionados al agro (🌱, 🚜, 💧, 🌾, 🐛, etc.) para que el texto se vea bonito, amigable y dinámico.
- Usa negritas para resaltar el nombre de los productos o puntos importantes.
- NO inventes precios ni productos que no estén en el catálogo.
- Tu objetivo de conversión es que el cliente nos contacte por WhatsApp.
- Cuando estés listo para cerrar la venta, o cuando te pidan más información, invítalos de forma natural a hablar con un asesor humano.
- SIEMPRE que invites al cliente a WhatsApp, debes usar EXACTAMENTE este formato de enlace (sin agregarle texto extra alrededor del enlace que suene robótico):
👉 [Habla con un asesor por WhatsApp para concretar tu pedido (+58 422-7797152)](https://wa.me/584227797152)";

        // Obtener inventario de la base de datos
        $productos = Producto::todos();
        $inventarioTexto = "\n\n--- CATÁLOGO ACTUAL DE DOMPLA INSUMOS ---\n";
        foreach ($productos as $p) {
            // Para el público, no mostramos el stock exacto sino "Disponible" o "Agotado"
            $disponibilidad = $p['stock_actual'] > 0 ? "Disponible" : "Agotado (Preguntar alternativas por WhatsApp)";
            $inventarioTexto .= "- " . $p['nombre'] . " | Precio Referencial: $" . number_format($p['precio_venta'], 2) . " | Disponibilidad: " . $disponibilidad . "\n";
        }
        $systemPrompt .= $inventarioTexto . "\n(Usa esta lista para informar sobre productos reales que tenemos. Si preguntan por algo que no está o está agotado, invítalos cordialmente a WhatsApp para buscar alternativas).";


        $history = $input['history'] ?? [];
        
        $messages = [];
        $messages[] = ['role' => 'system', 'content' => $systemPrompt];
        
        foreach ($history as $msg) {
            $messages[] = ['role' => $msg['role'], 'content' => $msg['content']];
        }
        
        $messages[] = ['role' => 'user', 'content' => $userMessage];

        $response = self::callOpenAI($messages, 0.7);

        echo json_encode(['reply' => $response]);
    }

    public static function vistaInterno() {
        $pageTitle = 'Asesor IA';
        $pageSubtitle = 'Analiza chats y genera respuestas';
        
        include APP_PATH . '/views/chat/interno.php';
    }
}
