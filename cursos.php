<?php
session_start();
include 'conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos de Ciberseguridad | CyberAcademy</title>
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
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 1.5rem;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--secondary-color);
        }
        
        .btn {
            display: inline-block;
            background-color: var(--accent-color);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #c0392b;
        }
        
        .courses {
            padding: 4rem 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            color: var(--dark-color);
        }
        
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .course-card {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
        }
        
        .course-img {
            height: 180px;
            background-color: #ddd;
            background-size: cover;
            background-position: center;
        }
        
        .course-info {
            padding: 1.5rem;
        }
        
        .course-info h3 {
            margin-top: 0;
            color: var(--primary-color);
        }
        
        .course-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
            color: #666;
            font-size: 0.9rem;
        }
        
        .tutor-info {
            display: flex;
            align-items: center;
            margin-top: 0.5rem;
        }
        
        .tutor-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #ccc;
            margin-right: 10px;
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">CyberAcademy</a>
                <div class="nav-links">
                    <a href="cursos.php">Cursos</a>
                    <a href="tutores.php">Tutores</a>
                    <a href="login.php">Iniciar Sesión</a>
                    
                </div>
            </nav>
        </div>
    </header>
    
    <section class="courses">
        <div class="container">
            <h2 class="section-title">Todos Nuestros Cursos</h2>
            
            <?php
            include 'conexion.php';
            
            // Consulta para obtener los cursos con información del tutor
            $query = "SELECT c.id, c.nombre as curso_nombre, c.descripcion, c.duracion, c.nivel, c.imagen, 
                             u.id as tutor_id, p.nombre as tutor_nombre, p.apellido as tutor_apellido
                      FROM curso c
                      JOIN usuario u ON c.tutor_id = u.id
                      JOIN persona p ON u.persona_id = p.id";
            
            $result = $conn->query($query);
            
            if ($result->num_rows > 0) {
    echo '<div class="course-grid">';
    
    while($row = $result->fetch_assoc()) {
        $img_url = "/imagenes/".$row['imagen'];
        
        echo '
        <div class="course-card">
            <div class="course-img" style="background-image: url('.$img_url.');"></div>
            <div class="course-info">
                <a href="detalle-de-curso.php?id=' . $row['id'] . '"><h3>'.htmlspecialchars($row['curso_nombre']).'</h3></a>
                <p>'.htmlspecialchars($row['descripcion']).'</p>
                
                <div class="tutor-info">
                    <div class="tutor-avatar"></div>
                    <span>'.htmlspecialchars($row['tutor_nombre'].' '.htmlspecialchars($row['tutor_apellido'])).'</span>
                </div>
                
                <div class="course-meta">
                    <span>'.$row['duracion'].' semanas</span>
                    <span>'.$row['nivel'].'</span>
                </div>
                
                <!-- BOTÓN AGREGAR AL CARRITO -->
                <form method="post" action="carrito.php" style="margin-top: 15px;">
                    <input type="hidden" name="curso_id" value="'.$row['id'].'">
                    <input type="hidden" name="nombre" value="'.htmlspecialchars($row['curso_nombre']).'">
                    <input type="hidden" name="precio" value="99.99">
                    <input type="hidden" name="imagen" value="'.$img_url.'">
                    <button type="submit" name="agregar_carrito" class="btn" style="width: 100%; margin-top: 10px;">
                        🛒 Agregar al Carrito - $99.99
                    </button>
                </form>
            </div>
        </div>';
    }
    
    echo '</div>';
} else {
                echo '<p style="text-align: center;">No hay cursos disponibles actualmente.</p>';
            }
            
            $conn->close();
            ?>
        </div>
    </section>
    
    <footer>
        <div class="container">
            <p>&copy; 2023 CyberAcademy. Todos los derechos reservados.</p>
            <div style="margin-top: 1rem;">
                <a href="#" style="color: white; margin: 0 10px;">Términos de Servicio</a>
                <a href="#" style="color: white; margin: 0 10px;">Política de Privacidad</a>
                <a href="#" style="color: white; margin: 0 10px;">Contacto</a>
            </div>
        </div>
    </footer>
</body>
</html>