<?php
session_start();
include "conexion.php";

$correo = $_POST['correo'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

if (empty($correo) || empty($contrasena)) {
    echo "Por favor complete todos los campos.";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM usuario WHERE usuario = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($usuario = $result->fetch_assoc()) {
    if ($contrasena == $usuario['password']) {
        // Guardar datos en sesión
        $_SESSION['usuario'] = $usuario['usuario'];
        $_SESSION['usuario_id'] = $usuario['id'];
        //$_SESSION['nombre'] = $usuario['nombre']; // Asumiendo que hay un campo 'nombre'
        header("Location: index.php");
        exit;
    } else {
        echo "Contraseña incorrecta.";
    }
} else {
    echo "Usuario no encontrado.";
}