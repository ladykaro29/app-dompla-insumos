<?php
/**
 * AuthController - Gestión de Acceso al Sistema
 */
// Asegurar que los modelos estén disponibles
require_once APP_PATH . '/models/Usuario.php';

class AuthController {
    /**
     * Muestra la vista de login
     */
    public static function showLogin() {
        if (Auth::isLoggedIn()) {
            header('Location: /dashboard');
            exit();
        }
        $csrf_token = Auth::generateCSRF();
        include APP_PATH . '/views/login/index.php';
    }

    /**
     * Procesa la petición de login
     */
    public static function login() {
        // Sanitización y validación de entrada
        $email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

        // Validar token CSRF
        if (!Auth::validateCSRF($token)) {
            $_SESSION['error'] = 'Sesión expirada o inválida. Intente de nuevo.';
            self::showLogin();
            return;
        }

        // Tasa de limitación o chequeo de reintentos aquí (opcional)
        $user = Usuario::verifyPassword($email, $password);

        if ($user) {
            // Verificar si el usuario está activo
            if ($user['estado'] !== 'Activo') {
                $_SESSION['error'] = 'Su cuenta ha sido desactivada temporalmente.';
                self::showLogin();
                return;
            }

            // Iniciar sesión y actualizar hora de entrada
            Auth::login($user);
            Usuario::updateLastLogin($user['id']);

            header('Location: /dashboard');
            exit();
        } else {
            $_SESSION['error'] = 'Correo electrónico o contraseña incorrectos.';
            self::showLogin();
        }
    }

    /**
     * Cierra la sesión del usuario
     */
    public static function logout() {
        Auth::logout();
        header('Location: /');
        exit();
    }
}
?>
