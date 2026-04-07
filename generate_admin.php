<?php
/**
 * Script para generar hash de contraseña inicial
 */
$password = "admin123";
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

echo "Generador de Contraseñas DOMPLA CAMPO\n";
echo "====================================\n";
echo "Contraseña: " . $password . "\n";
echo "Hashed: " . $hash . "\n\n";
echo "Usa este SQL para insertar el primer administrador:\n\n";
echo "INSERT INTO roles (id, nombre, descripcion) VALUES (1, 'admin', 'Administrador del sistema');\n";
echo "INSERT INTO usuarios (nombre_completo, email, contraseña, rol_id, estado) VALUES ('Admin Principal', 'admin@domplacampo.com', '" . $hash . "', 1, 'Activo');\n";
?>
