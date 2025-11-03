<?php
// guardar_postulacion.php
include '../conexion.php';

// Configurar la zona horaria si es necesario
date_default_timezone_set('America/Mexico_City');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger datos del formulario
    $firstName = $_POST['firstName'] ?? '';
    $lastName = $_POST['lastName'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $specialty = $_POST['specialty'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $certifications = $_POST['certifications'] ?? '';
    $motivation = $_POST['motivation'] ?? '';
    
    // Validar datos requeridos
    if (empty($firstName) || empty($lastName) || empty($email) || empty($specialty) || empty($experience) || empty($motivation)) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos obligatorios deben ser completados']);
        exit;
    }
    
    // Procesar el archivo CV si se subió
    $cvPath = null;
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/cvs/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = uniqid() . '_' . basename($_FILES['cv']['name']);
        $cvPath = $uploadDir . $fileName;
        
        if (!move_uploaded_file($_FILES['cv']['tmp_name'], $cvPath)) {
            echo json_encode(['success' => false, 'message' => 'Error al subir el archivo CV']);
            exit;
        }
    }
    
    // Iniciar transacción para asegurar la integridad de los datos
    $conn->begin_transaction();
    
    try {
        // 1. Insertar en la tabla persona
        $stmtPersona = $conn->prepare("INSERT INTO persona (nombre, apellido, fecha_nacimiento) VALUES (?, ?, ?)");
        // Como no tenemos fecha de nacimiento en el formulario, usamos una fecha por defecto
        $fechaNacimiento = '1980-01-01'; // Puedes cambiar esto o agregar un campo al formulario
        $stmtPersona->bind_param("sss", $firstName, $lastName, $fechaNacimiento);
        $stmtPersona->execute();
        $personaId = $stmtPersona->insert_id;
        $stmtPersona->close();
        
        // 2. Insertar en la tabla usuario
        // Generar un nombre de usuario único
        $username = strtolower($firstName[0] . $lastName) . rand(100, 999);
        // Contraseña temporal (en una aplicación real, deberías generar una contraseña segura)
        $password = 'temp_password_' . rand(1000, 9999);
        
        $stmtUsuario = $conn->prepare("INSERT INTO usuario (persona_id, usuario, contrasena, correo, tutor) VALUES (?, ?, ?, ?, NULL)");
        $stmtUsuario->bind_param("isss", $personaId, $username, $password, $email);
        $stmtUsuario->execute();
        $usuarioId = $stmtUsuario->insert_id;
        $stmtUsuario->close();
        
        // 3. Insertar en una tabla para almacenar la información específica de postulación
        // Primero verificar si la tabla existe, si no, crearla
        $checkTable = $conn->query("SHOW TABLES LIKE 'postulaciones_profesores'");
        if ($checkTable->num_rows == 0) {
            // Crear la tabla si no existe
            $createTable = "CREATE TABLE postulaciones_profesores (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario_id INT NOT NULL,
                telefono VARCHAR(20),
                especialidad VARCHAR(100) NOT NULL,
                experiencia INT NOT NULL,
                certificaciones TEXT,
                motivacion TEXT NOT NULL,
                cv_path VARCHAR(255),
                fecha_postulacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                estado ENUM('pendiente', 'revisado', 'aprobado', 'rechazado') DEFAULT 'pendiente',
                FOREIGN KEY (usuario_id) REFERENCES usuario(id)
            )";
            $conn->query($createTable);
        }
        
        $stmtPostulacion = $conn->prepare("INSERT INTO postulaciones_profesores (usuario_id, telefono, especialidad, experiencia, certificaciones, motivacion, cv_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmtPostulacion->bind_param("ississs", $usuarioId, $phone, $specialty, $experience, $certifications, $motivation, $cvPath);
        $stmtPostulacion->execute();
        $stmtPostulacion->close();
        
        // Confirmar la transacción
        $conn->commit();
        
        echo json_encode(['success' => true, 'message' => 'Solicitud guardada correctamente']);
        
    } catch (Exception $e) {
        // Revertir la transacción en caso de error
        $conn->rollback();
        
        // Eliminar el archivo CV si se subió pero hubo un error
        if ($cvPath && file_exists($cvPath)) {
            unlink($cvPath);
        }
        
        echo json_encode(['success' => false, 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}

$conn->close();
?>