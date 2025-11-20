<?php
// La contraseña que quieres convertir en hash
$password = '2005';  // La contraseña de "Daniela"

// Generar el hash
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Muestra el hash (para verificarlo)
echo "Hash generado: " . $hashedPassword . "<br>";

// Conectar a la base de datos
require_once __DIR__ . '/../conexion.php';
$pdo = (new conexion())->getConnection();

try {
    // Actualizar la contraseña en la base de datos
    // Usamos una consulta preparada para prevenir SQL Injection
    $stmt = $pdo->prepare("UPDATE administrador SET clave = ? WHERE usuario = ?");
    $stmt->execute([$hashedPassword, 'Daniela']); // Actualiza el hash para el usuario "Daniela"

    echo "Contraseña actualizada exitosamente.";
} catch (PDOException $e) {
    // Si hay un error, lo mostramos
    echo "Error al actualizar la contraseña: " . $e->getMessage();
}
?>
