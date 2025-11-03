<?php
include 'conexion.php';

// Obtener ID del curso desde la URL
$curso_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Consulta para obtener datos del curso
$query = "SELECT c.*, 
          p.nombre AS tutor_nombre, p.apellido AS tutor_apellido,
          p.bio AS tutor_bio, p.foto AS tutor_foto
          FROM curso c
          JOIN usuario u ON c.tutor_id = u.id
          JOIN persona p ON u.persona_id = p.id
          WHERE c.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $curso_id);
$stmt->execute();
$curso = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$curso) {
    header("HTTP/1.0 404 Not Found");
    die("Curso no encontrado");
}
?>
<?php
// Verificar si el usuario está inscrito (añade al inicio del curso.php)
$inscrito = false;
if (isset($_SESSION['usuario_id'])) {
    $check_inscripcion = $conn->prepare("SELECT id FROM curso_usuario WHERE usuario_id = ? AND curso_id = ?");
    $check_inscripcion->bind_param("ii", $_SESSION['usuario_id'], $curso_id);
    $check_inscripcion->execute();
    $inscrito = $check_inscripcion->get_result()->num_rows > 0;
    $check_inscripcion->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($curso['nombre']) ?> | CyberAcademy</title>
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --gray: #95a5a6;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }
        
        .course-hero {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .course-image {
            flex: 1;
            min-width: 300px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .course-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .course-info {
            flex: 2;
            min-width: 300px;
        }
        
        .course-title {
            font-size: 2.5rem;
            margin-top: 0;
            color: var(--primary);
        }
        
        .course-meta {
            display: flex;
            gap: 1rem;
            margin: 1.5rem 0;
        }
        
        .meta-item {
            background: var(--light);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        .course-description {
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }
        
        .btn {
            display: inline-block;
            background: var(--accent);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        .tutor-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--light);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 2rem 0;
        }
        
        .tutor-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .tutor-info h3 {
            margin: 0 0 0.5rem;
        }
        
        .tutor-bio {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .course-content {
            margin: 3rem 0;
        }
        
        .module {
            margin-bottom: 2rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 1rem;
        }
        
        .module-title {
            color: var(--primary);
        }
        
        @media (max-width: 768px) {
            .course-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <h1>CyberAcademy</h1>
        </div>
    </header>
    
    <main class="container">
        <article class="course-hero">
            <div class="course-image">
                <img src="../imagenes/<?= htmlspecialchars($curso['imagen']) ?>" alt="<?= htmlspecialchars($curso['nombre']) ?>">
            </div>
            
            <div class="course-info">
                <h1 class="course-title"><?= htmlspecialchars($curso['nombre']) ?></h1>
                
                <div class="course-meta">
                    <span class="meta-item"><?= htmlspecialchars($curso['nivel']) ?></span>
                    <span class="meta-item"><?= htmlspecialchars($curso['duracion']) ?> semanas</span>
                </div>
                
                <p class="course-description"><?= nl2br(htmlspecialchars($curso['descripcion'])) ?></p>
                
                <a href="#inscribirse" class="btn">Inscribirse en el curso</a>
            </div>
        </article>
        
        <section class="tutor-card">
            <img src="../imagenes/tutores/<?= htmlspecialchars($curso['tutor_foto']) ?>" alt="<?= htmlspecialchars($curso['tutor_nombre']) ?>" class="tutor-avatar">
            
            <div class="tutor-info">
                <h3>Tutor: <?= htmlspecialchars($curso['tutor_nombre'] . ' ' . htmlspecialchars($curso['tutor_apellido'])) ?></h3>
                <p class="tutor-bio"><?= nl2br(htmlspecialchars($curso['tutor_bio'])) ?></p>
            </div>
        </section>
        
        <section class="course-content">
            <h2>Contenido del curso</h2>
            
            <?php
            
            if ($curso['modulos']) {
                echo $curso['modulos'];
            } else {
                echo '<p>El contenido del curso estará disponible pronto.</p>';
            }
            ?>
        </section>

        <!-- En la sección de inscripción -->
        <section id="inscribirse" style="margin: 4rem 0; padding: 2rem; background: var(--light); border-radius: 8px;">
            <h2>¿Listo para comenzar?</h2>
            <?php if ($inscrito): ?>
                <p>¡Ya estás inscrito en este curso!</p>
                <a href="mi_curso.php?id=<?= $curso_id ?>" class="btn">Continuar curso</a>
            <?php else: ?>
                <p>Inscríbete ahora y accede a todo el contenido del curso.</p>
                <a href="inscripcion.php?curso_id=<?= $curso_id ?>" class="btn">Inscribirse ahora ya mismo</a>
            <?php endif; ?>
        </section>
    </main>
    
    <footer style="background: var(--dark); color: white; padding: 2rem 0; text-align: center; margin-top: 3rem;">
        <div class="container">
            <p>© <?= date('Y') ?> CyberAcademy. Todos los derechos reservados.</p>
        </div>
    </footer>
    
    <?php $conn->close(); ?>
</body>
</html>