<?php
/**
 * Database Helper - Gestión de Conexiones PDO
 */
class Database {
    private static $instance = null;
    private static $connection = null;

    /**
     * Obtiene la instancia única de la conexión
     */
    public static function getConnection() {
        if (self::$connection === null) {
            try {
                // Parámetros de conexión de los archivos de configuración
                $host = defined('DB_HOST') ? DB_HOST : 'localhost';
                $db_name = defined('DB_NAME') ? DB_NAME : 'dompla_admin_db';
                $user = defined('DB_USER') ? DB_USER : 'dompla_user';
                $pass = defined('DB_PASS') ? DB_PASS : '';
                $charset = defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4';

                $dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];

                self::$connection = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                error_log("Database connection error: " . $e->getMessage());
                if (defined('APP_ENV') && APP_ENV === 'development') {
                    die("Database connection failed: " . $e->getMessage());
                } else {
                    die("Ha ocurrido un problema técnico. Por favor, intente más tarde.");
                }
            }
        }
        return self::$connection;
    }

    /**
     * Prepara y ejecuta una consulta SQL básica
     */
    public static function query($sql, $params = []) {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Obtiene un registro único
     */
    public static function fetchOne($sql, $params = []) {
        return self::query($sql, $params)->fetch();
    }

    /**
     * Obtiene todos los resultados
     */
    public static function fetchAll($sql, $params = []) {
        return self::query($sql, $params)->fetchAll();
    }

    /**
     * Obtiene el ID del último registro insertado
     */
    public static function lastInsertId() {
        return self::getConnection()->lastInsertId();
    }
}
?>
