<!-- procesar_registro.php -->
<?php
include('conexion.php');

$errores = [];

// Validaciones
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validar Nombre/Apellido
    if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/", $_POST['nombre'])) {
        $errores['nombre'] = "Solo letras y espacios";
    }
    
    if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/", $_POST['apellido'])) {
        $errores['apellido'] = "Solo letras y espacios";
    }
    
    // Validar Edad
    $fecha_nac = new DateTime($_POST['fecha_nacimiento']);
    $hoy = new DateTime();
    $edad = $hoy->diff($fecha_nac)->y;
    if ($edad < 18) {
        $errores['fecha'] = "Debes ser mayor de 18 años";
    }
    
    // Validar Usuario
    if (preg_match("/\s/", $_POST['usuario'])) {
        $errores['usuario'] = "No se permiten espacios";
    } else {
        $check_user = $conn->query("SELECT usuario FROM usuario WHERE usuario = '".$conn->real_escape_string($_POST['usuario'])."'");
        if ($check_user->num_rows > 0) {
            $errores['usuario'] = "Usuario ya existe";
        }
    }
    
    // Validar Contraseña
    if (strlen($_POST['contrasena']) < 8 || 
        !preg_match("/[A-Z]/", $_POST['contrasena']) || 
        !preg_match("/[0-9]/", $_POST['contrasena'])) {
        $errores['contrasena'] = "Mínimo 8 caracteres con mayúscula y número";
    }
    
    if ($_POST['contrasena'] !== $_POST['confirmar_contrasena']) {
        $errores['confirmacion'] = "Las contraseñas no coinciden";
    }
    
    // Validar Correo
    if (!filter_var($_POST['correo'], FILTER_VALIDATE_EMAIL)) {
        $errores['correo'] = "Correo inválido";
    }
    
    // Si no hay errores
    if (empty($errores)) {
        // Insertar en Persona
        $stmt = $conn->prepare("INSERT INTO persona (nombre, apellido, fechadena) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $_POST['nombre'], $_POST['apellido'], $_POST['fecha_nacimiento']);
        $stmt->execute();
        $persona_id = $stmt->insert_id;
        
        // Insertar en Usuario
        $stmt = $conn->prepare("INSERT INTO usuario (persona_id, usuario, password, correo) VALUES (?, ?, ?, ?)");
        $contrasena_plana = $_POST['contrasena']; // ¡Atención! Almacenamiento en texto plano (no recomendado)
        $stmt->bind_param("isss", $persona_id, $_POST['usuario'], $contrasena_plana, $_POST['correo']);
        $stmt->execute();
        
        header("Location: registro_exitoso.php");
        exit();
    }
}

// Si hay errores, mostrar formulario nuevamente
include('registro.php');
?>