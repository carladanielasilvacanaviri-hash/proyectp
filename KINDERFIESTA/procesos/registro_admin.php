<?php
// procesos/registro_admin.php

// Verificar que el formulario se haya enviado mediante POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Método no permitido.";
    exit;
}

// Incluir la conexión a la base de datos
require_once __DIR__ . '/../conexion.php';

// Obtener los datos del formulario
$usuario = $_POST['usuario'] ?? '';
$clave = $_POST['clave'] ?? '';  // La contraseña ingresada por el administrador

// Verificar que los campos no estén vacíos
if (empty($usuario) || empty($clave)) {
    echo "Usuario y contraseña son requeridos.";
    exit;
}

// Hashear la contraseña antes de guardarla
$claveHash = password_hash($clave, PASSWORD_DEFAULT);  // Hashea la contraseña

// Conectar a la base de datos
$pdo = (new conexion())->getConnection();

try {
    // Usar una consulta preparada para insertar el nuevo administrador
    $stmt = $pdo->prepare("INSERT INTO administrador (usuario, clave) VALUES (?, ?)");
    $stmt->execute([$usuario, $claveHash]);

    echo "Administrador registrado con éxito.";
} catch(PDOException $e) {
    // Manejo de errores
    echo "Error al registrar el administrador: " . $e->getMessage();
}
?>