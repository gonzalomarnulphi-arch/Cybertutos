<?php
session_start();
include 'conexion.php';

// Verificar admin
if (!isset($_SESSION['usuario']) || $conn->query("SELECT rol FROM usuario WHERE usuario = '{$_SESSION['usuario']}'")->fetch_assoc()['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$page_title = "Gestión de Usuarios | Admin";
include 'header.php';
?>

<section class="section">
    <div class="container">
        <h1 class="section-title">Gestión de Usuarios</h1>
        <!-- Contenido de gestión de usuarios -->
    </div>
</section>

<?php include 'footer.php'; ?>