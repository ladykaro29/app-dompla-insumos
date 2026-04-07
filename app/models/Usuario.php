<?php
/**
 * Usuario Model - Gestión de Usuarios
 */
class Usuario {
    private static $table = 'usuarios';

    /**
     * Busca un usuario por su correo electrónico
     */
    public static function findByEmail($email) {
        $sql = "SELECT * FROM " . self::$table . " WHERE email = :email LIMIT 1";
        return Database::fetchOne($sql, ['email' => $email]);
    }

    /**
     * Busca un usuario por su ID
     */
    public static function findById($id) {
        $sql = "SELECT * FROM " . self::$table . " WHERE id = :id LIMIT 1";
        return Database::fetchOne($sql, ['id' => $id]);
    }

    /**
     * Verifica la contraseña del usuario
     */
    public static function verifyPassword($email, $password) {
        $user = self::findByEmail($email);
        if ($user && password_verify($password, $user['contraseña'])) {
            return $user;
        }
        return false;
    }

    /**
     * Actualiza la fecha de última sesión
     */
    public static function updateLastLogin($id) {
        $sql = "UPDATE " . self::$table . " SET ultima_sesion = NOW() WHERE id = :id";
        return Database::query($sql, ['id' => $id]);
    }

    /**
     * Obtiene el rol del usuario
     */
    public static function getRole($id) {
        $sql = "SELECT roles.* FROM roles 
                INNER JOIN " . self::$table . " ON " . self::$table . ".rol_id = roles.id 
                WHERE " . self::$table . ".id = :id LIMIT 1";
        return Database::fetchOne($sql, ['id' => $id]);
    }
}
?>
