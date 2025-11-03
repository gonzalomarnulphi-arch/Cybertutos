<?php
session_start();
include 'conexion.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php?redirect=curso_usuario&curso_id=".$_GET['curso_id']);
    exit();
}

$usuario = $_SESSION['usuario'];
$curso_id = intval($_GET['curso_id']);

// Verificar si el curso existe
$stmt = $conn->prepare("SELECT id FROM curso WHERE id = ?");
$stmt->bind_param("i", $curso_id);
$stmt->execute();
$curso = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$curso) {
    die("Curso no encontrado");
}

// Verificar si ya está inscrito
$stmt = $conn->prepare("SELECT id FROM curso_usuario WHERE usuario_id = ? AND curso_id = ?");
$stmt->bind_param("ii", $usuario, $curso_id);
$stmt->execute();
$inscripcion = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($inscripcion) {
    header("Location: mi_curso.php?id=".$curso_id);
    exit();
}

// Registrar la inscripción
// Registrar la inscripción
//$stm1 = $conn->prepare("SELECT id FROM usuario WHERE usuario = '$usuario'");
//$stm1->execute();
$result = $conn->query("SELECT id FROM usuario WHERE usuario = '$usuario'");
$row = $result->fetch_assoc(); // Obtener los datos primero
echo $row['id']; // Luego acceder al campo específico
$usuario_id = $row['id'];

echo $usuario_id;
$fecha = new DateTime();
$stmt = $conn->prepare("INSERT INTO curso_usuario (usuario_id, curso_id, fecha_inscripcion) VALUES (?, ?, $fecha->format('Y-m-d H:i:s'))");
$stmt->bind_param("ii", $usuario_id, $curso_id);

if ($stmt->execute()) {
    // Inscripción exitosa
    header("Location: mi_curso.php?id=".$curso_id);
} else {
    // Error al inscribirse
    echo "Error al inscribirse: " . $conn->error;
}

$stmt->close();
$conn->close();
?>