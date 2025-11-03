<?php
if (session_status() == PHP_SESSION_NONE) {
      session_start();
  }
?>
    <?php 
    include 'conexion.php';
    // Verificar si es admin
    $usuario = $_SESSION['usuario'];
    $user_result = $conn->query("SELECT rol FROM usuario WHERE usuario = '$usuario'");
    $user_data = $user_result->fetch_assoc();
    ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'CyberAcademy'; ?></title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">CyberAcademy</a>
                <div class="nav-links">
                    <a href="cursos.php">Cursos</a>
                    <a href="tutores.php">Tutores</a>
                    <a href="carrito.php">
                        🛒 Carrito 
                        <?php if(isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0): ?>
                            <span class="cart-badge">(<?php echo count($_SESSION['carrito']); ?>)</span>
                        <?php endif; ?>
                    </a>
                    <?php if(isset($_SESSION['usuario'])): ?>

    
    <?php if($user_data['rol'] === 'admin'): ?>
        <a href="admin.php">Panel Admin</a>
    <?php endif; ?>
    
    <a href='perfil.php'>Mi Perfil</a>
    <a href='logout.php'>Cerrar sesión</a>
    <span class='user-welcome'>Hola, <?php echo $_SESSION['usuario']; ?></span>
<?php else: ?>
    <a href='login.php'>Iniciar Sesión</a>
    <a href='registro.php' class='btn'>Registrarse</a>
<?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
    
    <main>