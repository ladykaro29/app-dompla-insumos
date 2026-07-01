<?php

class PublicController {
    public static function landing() {
        // Cargar la vista de la landing page pública
        require_once APP_PATH . '/views/public/landing.php';
    }
}
