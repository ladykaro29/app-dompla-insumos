<?php
/**
 * Auth Helper - Gestión de Autenticación
 */
class Auth {
    /**
     * Inicia una sesión segura
     */
    public static function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            // Configuraciones de seguridad de la cookie de sesión
            session_set_cookie_params([
                'lifetime' => SESSION_LIFETIME,
                'path' => '/',
                'domain' => '',
                'secure' => isset($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }
    }

    /**
     * Verifica si el usuario está logueado
     */
    public static function isLoggedIn() {
        self::initSession();
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    /**
     * Realiza el login del usuario
     */
    public static function login($user) {
        self::initSession();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nombre_completo'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['rol_id'];
        $_SESSION['last_activity'] = time();
    }

    /**
     * Cierra la sesión
     */
    public static function logout() {
        self::initSession();
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    /**
     * Verifica permisos del usuario
     */
    public static function checkRole($role_id) {
        if (!self::isLoggedIn()) return false;
        return $_SESSION['user_role'] == $role_id;
    }

    /**
     * Genera un token CSRF
     */
    public static function generateCSRF() {
        self::initSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Valida el token CSRF
     */
    public static function validateCSRF($token) {
        self::initSession();
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
?>
