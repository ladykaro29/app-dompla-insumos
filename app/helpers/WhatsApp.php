<?php
/**
 * WhatsApp Helper - Integración con Evolution API
 */
class WhatsApp {
    private static $apiUrl = null;
    private static $apiKey = null;
    private static $instance = null;

    private static function init() {
        if (self::$apiUrl === null) {
            self::$apiUrl = getenv('EVOLUTION_API_URL');
            self::$apiKey = getenv('EVOLUTION_API_KEY');
            self::$instance = getenv('EVOLUTION_INSTANCE');
        }
    }

    /**
     * Envía un mensaje de texto simple
     */
    public static function sendText($to, $text) {
        self::init();
        if (!self::$apiUrl || !self::$apiKey || !self::$instance) return false;

        $endpoint = self::$apiUrl . "/message/sendText/" . self::$instance;
        $to = self::formatNumber($to);

        $data = [
            "number" => $to,
            "options" => [
                "delay" => 1200,
                "presence" => "composing",
                "linkPreview" => false
            ],
            "textMessage" => [
                "text" => $text
            ]
        ];

        return self::makeRequest($endpoint, $data);
    }

    /**
     * Envía una notificación de nueva factura
     */
    public static function sendInvoiceNotification($to, $facturaNumero, $monto, $link = null) {
        $msg = "🔔 *DOMPLA CAMPO - Notificación de Pago*\n\n";
        $msg .= "Estimado cliente, se ha generado la factura *#$facturaNumero*.\n";
        $msg .= "Monto Total: *$monto USD*\n\n";
        if ($link) {
            $msg .= "Puede realizar su pago aquí: $link\n\n";
        }
        $msg .= "¡Gracias por su preferencia! 🌱";
        
        return self::sendText($to, $msg);
    }

    /**
     * Formatea el número de teléfono
     */
    private static function formatNumber($number) {
        // Eliminar caracteres no numéricos
        $number = preg_replace('/[^0-9]/', '', $number);
        // Asegurar que tenga el formato correcto (ej. 58...)
        if (strlen($number) === 10) {
            $number = '58' . $number;
        }
        return $number;
    }

    /**
     * Realiza la petición cURL a Evolution API
     */
    private static function makeRequest($url, $data) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'apikey: ' . self::$apiKey
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            return json_decode($response, true);
        }
        
        error_log("WhatsApp API Error ($httpCode): " . $response);
        return false;
    }
}
