<?php
session_start();
include 'conexion.php';

// Verificar autenticación
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Obtener el ID del usuario
$usuario_nombre = $_SESSION['usuario'];
$usuario_result = $conn->query("SELECT id FROM usuario WHERE usuario = '$usuario_nombre'");
$usuario_data = $usuario_result->fetch_assoc();
$usuario_id = $usuario_data['id'];

$curso_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Verificar inscripción
$query = "SELECT c.*, cu.fecha_inscripcion, cu.progreso 
          FROM curso c
          JOIN curso_usuario cu ON c.id = cu.curso_id
          WHERE cu.usuario_id = ? AND cu.curso_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $usuario_id, $curso_id);
$stmt->execute();
$curso = $stmt->get_result()->fetch_assoc();

if (!$curso) {
    die("No estás inscrito en este curso o no existe");
}

// Obtener módulos del curso
$modulos_query = "SELECT m.*, 
                  (SELECT COUNT(*) FROM lecciones l WHERE l.modulo_id = m.id) as total_lecciones,
                  (SELECT SUM(l.duracion) FROM lecciones l WHERE l.modulo_id = m.id) as total_duracion
                  FROM modulos m 
                  WHERE m.curso_id = ? 
                  ORDER BY m.orden";
$stmt_modulos = $conn->prepare($modulos_query);
$stmt_modulos->bind_param("i", $curso_id);
$stmt_modulos->execute();
$modulos = $stmt_modulos->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Curso: <?= htmlspecialchars($curso['nombre']) ?> | CyberAcademy</title>
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
        }
        
        .modulo {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 4px solid var(--secondary);
        }
        
        .leccion {
            padding: 0.8rem;
            margin: 0.5rem 0;
            background: #f8f9fa;
            border-radius: 4px;
            border-left: 3px solid #6c757d;
        }
        
        .leccion-completada {
            background: #d4edda;
            border-left-color: #28a745;
        }
        
        .badge {
            background: var(--secondary);
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: 12px;
            font-size: 0.8rem;
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    
    <div class="container">
        <h1><?= htmlspecialchars($curso['nombre']) ?></h1>
        
        <div class="progress-container">
            <div class="progress-bar" style="width: <?= $curso['progreso'] ?? 0 ?>%"></div>
        </div>
        <p>Progreso: <?= $curso['progreso'] ?? 0 ?>% completado</p>
        
        <h2>Módulos del Curso</h2>
        
        <?php if($modulos->num_rows > 0): ?>
            <?php while($modulo = $modulos->fetch_assoc()): ?>
                <div class="modulo">
                    <h3>
                        <?= htmlspecialchars($modulo['titulo']) ?>
                        <span class="badge">
                            <?= $modulo['total_lecciones'] ?> lecciones
                        </span>
                        <?php if($modulo['total_duracion']): ?>
                            <span class="badge" style="background: var(--accent);">
                                <?= $modulo['total_duracion'] ?> min
                            </span>
                        <?php endif; ?>
                    </h3>
                    
                    <?php if($modulo['descripcion']): ?>
                        <p><?= htmlspecialchars($modulo['descripcion']) ?></p>
                    <?php endif; ?>
                    
                    <!-- Aquí irían las lecciones de este módulo -->
                    <?php
                    $lecciones_query = "SELECT l.*, 
                                      (SELECT COUNT(*) FROM lecciones_completadas lc 
                                       WHERE lc.leccion_id = l.id AND lc.usuario_id = ?) as completada
                                      FROM lecciones l 
                                      WHERE l.modulo_id = ? 
                                      ORDER BY l.orden";
                    $stmt_lecciones = $conn->prepare($lecciones_query);
                    $stmt_lecciones->bind_param("ii", $usuario_id, $modulo['id']);
                    $stmt_lecciones->execute();
                    $lecciones = $stmt_lecciones->get_result();
                    ?>
                    
                    <?php if($lecciones->num_rows > 0): ?>
                        <div class="lecciones">
                            <?php while($leccion = $lecciones->fetch_assoc()): ?>
                                <div class="leccion <?= $leccion['completada'] ? 'leccion-completada' : '' ?>">
                                    <h4>
                                        <?php if($leccion['completada']): ?>
                                            ✅ 
                                        <?php endif; ?>
                                        <?= htmlspecialchars($leccion['titulo']) ?>
                                        <?php if($leccion['duracion']): ?>
                                            <small>(<?= $leccion['duracion'] ?> min)</small>
                                        <?php endif; ?>
                                    </h4>
                                    <a href="leccion.php?id=<?= $leccion['id'] ?>" class="btn">
                                        <?= $leccion['completada'] ? 'Repasar' : 'Comenzar' ?>
                                    </a>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p>Las lecciones de este módulo estarán disponibles pronto.</p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Los módulos de este curso estarán disponibles pronto.</p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>