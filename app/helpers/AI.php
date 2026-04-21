<?php
/**
 * AI Helper - Integración con OpenAI para recomendaciones de insumos
 */
class AI {
    private static $apiKey = null;

    private static function init() {
        if (self::$apiKey === null) {
            self::$apiKey = getenv('OPENAI_API_KEY');
        }
    }

    /**
     * Genera una recomendación basada en productos y una consulta del cliente
     */
    public static function getRecommendation($query, $productosDisponibles) {
        self::init();
        if (!self::$apiKey) return "IA no configurada.";

        $url = "https://api.openai.com/v1/chat/completions";
        
        // Crear contexto del catálogo
        $contexto = "Catálogo de Insumos Dompla:\n";
        foreach ($productosDisponibles as $p) {
            $contexto .= "- {$p['nombre']} ({$p['categoria_nombre']}): {$p['descripcion']}. Precio: \${$p['precio_venta']}\n";
        }

        $data = [
            "model" => "gpt-3.5-turbo",
            "messages" => [
                [
                    "role" => "system",
                    "content" => "Eres un experto agrónomo asistente de DOMPLA CAMPO. Tu tarea es recomendar insumos agrícolas basados únicamente en el catálogo proporcionado. Responde de forma profesional, breve y persuasiva. Si no sabes la respuesta o no está en el catálogo, indica que un agente humano lo contactará."
                ],
                [
                    "role" => "user",
                    "content" => "Contexto: $contexto\n\nConsulta del cliente: $query"
                ]
            ],
            "temperature" => 0.7
        ];

        $response = self::makeRequest($url, $data);
        return $response['choices'][0]['message']['content'] ?? "Lo siento, no pude generar una recomendación en este momento.";
    }

    private static function makeRequest($url, $data) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . self::$apiKey
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }
}
