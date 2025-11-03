<?php
session_start();
include 'conexion.php';

// Verificar autenticación
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// DEBUG: Verificar qué hay en sesión
echo "<!-- DEBUG: Usuario en sesión: " . $usuario . " -->";

// Obtener información del usuario CON DEBUG
$sql = "SELECT u.*, p.nombre, p.apellido
        FROM usuario u 
        JOIN persona p ON u.persona_id = p.id 
        WHERE u.usuario = ?";
        
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // DEBUG: Verificar número de filas
    echo "<!-- DEBUG: Filas encontradas: " . $result->num_rows . " -->";
    
    if ($result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
        
        // DEBUG: Mostrar todos los datos obtenidos
        echo "<!-- DEBUG: Datos usuario: " . print_r($user_data, true) . " -->";
        
        // DEBUG: Verificar columnas específicas
        echo "<!-- DEBUG: nombre existe: " . (isset($user_data['nombre']) ? 'SÍ' : 'NO') . " -->";
        echo "<!-- DEBUG: apellido existe: " . (isset($user_data['apellido']) ? 'SÍ' : 'NO') . " -->";
        echo "<!-- DEBUG: correo existe: " . (isset($user_data['correo']) ? 'SÍ' : 'NO') . " -->";
        
    } else {
        echo "<!-- DEBUG: No se encontraron filas -->";
        $user_data = null;
    }
    $stmt->close();
} else {
    echo "<!-- DEBUG: Error en prepare: " . $conn->error . " -->";
    $user_data = null;
}

// Si no hay datos, mostrar mensaje y detener
if (!$user_data) {
    die("<div style='color: red; padding: 20px;'>Error: No se pudieron cargar los datos del usuario. Contacta al administrador.</div>");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - CyberAcademy</title>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
            color: #333;
        }
        
        header {
            background-color: var(--primary-color);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .profile-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .profile-header {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .profile-section {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .pedido-item, .curso-item {
            border-bottom: 1px solid #eee;
            padding: 1rem 0;
        }
        
        .pedido-item:last-child, .curso-item:last-child {
            border-bottom: none;
        }
        
        .btn {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 0.5rem;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .btn-primary {
            background: #2c3e50;
        }
        
        .btn-primary:hover {
            background: #1a252f;
        }
        
        .btn-danger {
            background: #e74c3c;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
        
        .debug-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    
    <div class="profile-container">
        <div class="profile-header">
            <h1>Mi Perfil</h1>
            <p>Bienvenido, 
               
        <?php 
        echo $user_data['nombre'] . ' ' . $user_data['apellido'];
        ?>
    </p>
            </p>
        </div>
        
        <div class="grid-2">
            <div class="profile-section">
                <h2>Mis Cursos</h2>
                <?php 
                // Obtener cursos inscritos
                $cursos_query = "SELECT c.*, cu.fecha_inscripcion 
                                 FROM curso c 
                                 JOIN curso_usuario cu ON c.id = cu.curso_id 
                                 WHERE cu.usuario_id = ?";
                $stmt_cursos = $conn->prepare($cursos_query);
                if ($stmt_cursos) {
                    $stmt_cursos->bind_param("i", $user_data['id']);
                    $stmt_cursos->execute();
                    $cursos_inscritos = $stmt_cursos->get_result();
                    
                    if($cursos_inscritos->num_rows > 0): ?>
                        <?php while($curso = $cursos_inscritos->fetch_assoc()): ?>
                            <div class="curso-item">
                                <h3><?php echo htmlspecialchars($curso['nombre']); ?></h3>
                                <p>Inscrito el: <?php echo date('d/m/Y', strtotime($curso['fecha_inscripcion'])); ?></p>
                                <a href="mi_curso.php?id=<?php echo $curso['id']; ?>" class="btn">Continuar Curso</a>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No estás inscrito en ningún curso aún.</p>
                        <a href="cursos.php" class="btn btn-primary">Explorar Cursos</a>
                    <?php endif;
                    $stmt_cursos->close();
                } else {
                    echo "<p>Error al cargar los cursos.</p>";
                }
                ?>
            </div>
            
            <div class="profile-section">
                <h2>Historial de Pedidos</h2>
                <?php 
                // Obtener pedidos del usuario
                $pedidos_query = "SELECT p.* FROM pedidos p WHERE p.usuario_id = ? ORDER BY p.fecha_pedido DESC";
                $stmt_pedidos = $conn->prepare($pedidos_query);
                if ($stmt_pedidos) {
                    $stmt_pedidos->bind_param("i", $user_data['id']);
                    $stmt_pedidos->execute();
                    $pedidos = $stmt_pedidos->get_result();
                    
                    if($pedidos->num_rows > 0): ?>
                        <?php while($pedido = $pedidos->fetch_assoc()): ?>
                            <div class="pedido-item">
                                <h3>Pedido #<?php echo str_pad($pedido['id'], 6, '0', STR_PAD_LEFT); ?></h3>
                                <p>Fecha: <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></p>
                                <p>Total: $<?php echo number_format($pedido['total'], 2); ?></p>
                                <p>Estado: <?php echo ucfirst($pedido['estado']); ?></p>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No tienes pedidos realizados.</p>
                    <?php endif;
                    $stmt_pedidos->close();
                } else {
                    echo "<p>Error al cargar los pedidos.</p>";
                }
                ?>
            </div>
        </div>
        
        <div class="profile-section">
            <h2>Información de la Cuenta</h2>
            <p><strong>Usuario:</strong> <?php echo htmlspecialchars($user_data['usuario'] ?? 'No disponible'); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user_data['correo'] ?? 'No disponible'); ?></p>
            <p><strong>Nombre:</strong> <?php echo htmlspecialchars(($user_data['nombre'] ?? 'No disponible') . ' ' . ($user_data['apellido'] ?? '')); ?></p>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <p>&copy; 2025 CyberAcademy. Todos los derechos reservados.</p>
            <div style="margin-top: 1rem;">
                <a href="#" style="color: white; margin: 0 10px;">Términos de Servicio</a>
                <a href="#" style="color: white; margin: 0 10px;">Política de Privacidad</a>
                <a href="#" style="color: white; margin: 0 10px;">Contacto</a>
            </div>
        </div>
    </footer>
</body>
</html>