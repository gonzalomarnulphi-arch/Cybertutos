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

$leccion_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener información de la lección
$leccion_query = "SELECT l.*, m.titulo as modulo_titulo, m.curso_id, c.nombre as curso_nombre,
                 (SELECT COUNT(*) FROM lecciones_completadas lc WHERE lc.leccion_id = l.id AND lc.usuario_id = ?) as completada
                 FROM lecciones l
                 JOIN modulos m ON l.modulo_id = m.id
                 JOIN curso c ON m.curso_id = c.id
                 WHERE l.id = ?";

$stmt = $conn->prepare($leccion_query);
$stmt->bind_param("ii", $usuario_id, $leccion_id);
$stmt->execute();
$leccion = $stmt->get_result()->fetch_assoc();

if (!$leccion) {
    die("Lección no encontrada o no tienes acceso");
}

// Obtener lecciones del mismo módulo para la navegación
$lecciones_query = "SELECT id, titulo FROM lecciones WHERE modulo_id = ? ORDER BY orden";
$stmt_lecciones = $conn->prepare($lecciones_query);
$stmt_lecciones->bind_param("i", $leccion['modulo_id']);
$stmt_lecciones->execute();
$todas_lecciones = $stmt_lecciones->get_result();

// Convertir a array para navegación
$lecciones_array = [];
while($l = $todas_lecciones->fetch_assoc()) {
    $lecciones_array[] = $l;
}

// Encontrar posición actual
$current_index = array_search($leccion_id, array_column($lecciones_array, 'id'));
$prev_leccion = ($current_index > 0) ? $lecciones_array[$current_index - 1] : null;
$next_leccion = ($current_index < count($lecciones_array) - 1) ? $lecciones_array[$current_index + 1] : null;

// Marcar como completada si no lo está
if (!$leccion['completada'] && isset($_POST['marcar_completada'])) {
    $completar_stmt = $conn->prepare("INSERT INTO lecciones_completadas (usuario_id, leccion_id) VALUES (?, ?)");
    $completar_stmt->bind_param("ii", $usuario_id, $leccion_id);
    
    if ($completar_stmt->execute()) {
        // Actualizar progreso del curso
        actualizarProgresoCurso($conn, $usuario_id, $leccion['curso_id']);
        header("Location: leccion.php?id=$leccion_id");
        exit();
    }
}

// Función para actualizar progreso del curso
function actualizarProgresoCurso($conn, $usuario_id, $curso_id) {
    // Contar lecciones totales del curso
    $total_query = "SELECT COUNT(*) as total 
                   FROM lecciones l 
                   JOIN modulos m ON l.modulo_id = m.id 
                   WHERE m.curso_id = ?";
    $stmt_total = $conn->prepare($total_query);
    $stmt_total->bind_param("i", $curso_id);
    $stmt_total->execute();
    $total_result = $stmt_total->get_result()->fetch_assoc();
    $total_lecciones = $total_result['total'];
    
    // Contar lecciones completadas del curso
    $completadas_query = "SELECT COUNT(*) as completadas 
                         FROM lecciones_completadas lc 
                         JOIN lecciones l ON lc.leccion_id = l.id 
                         JOIN modulos m ON l.modulo_id = m.id 
                         WHERE lc.usuario_id = ? AND m.curso_id = ?";
    $stmt_completadas = $conn->prepare($completadas_query);
    $stmt_completadas->bind_param("ii", $usuario_id, $curso_id);
    $stmt_completadas->execute();
    $completadas_result = $stmt_completadas->get_result()->fetch_assoc();
    $lecciones_completadas = $completadas_result['completadas'];
    
    // Calcular progreso
    $progreso = ($total_lecciones > 0) ? round(($lecciones_completadas / $total_lecciones) * 100) : 0;
    
    // Actualizar progreso en curso_usuario
    $update_progreso = $conn->prepare("UPDATE curso_usuario SET progreso = ? WHERE usuario_id = ? AND curso_id = ?");
    $update_progreso->bind_param("iii", $progreso, $usuario_id, $curso_id);
    $update_progreso->execute();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($leccion['titulo']) ?> | CyberAcademy</title>
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --success: #27ae60;
            --light: #ecf0f1;
            --dark: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
        }
        
        header {
            background-color: var(--primary);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .leccion-container {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .leccion-header {
            border-bottom: 2px solid var(--light);
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        
        .leccion-content {
            line-height: 1.8;
            font-size: 1.1rem;
        }
        
        .leccion-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1rem 0;
        }
        
        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 */
            height: 0;
            margin: 2rem 0;
        }
        
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 8px;
        }
        
        .btn {
            display: inline-block;
            background: var(--secondary);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            margin-right: 1rem;
        }
        
        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: var(--success);
        }
        
        .btn-success:hover {
            background: #219653;
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid var(--secondary);
            color: var(--secondary);
        }
        
        .btn-outline:hover {
            background: var(--secondary);
            color: white;
        }
        
        .navegacion {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--light);
        }
        
        .badge {
            background: var(--accent);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-left: 1rem;
        }
        
        .badge-success {
            background: var(--success);
        }
        
        .completada-info {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
            border-left: 4px solid var(--success);
        }
        
        .meta-info {
            display: flex;
            gap: 2rem;
            margin: 1rem 0;
            color: #666;
            font-size: 0.9rem;
        }
        
        footer {
            background-color: var(--dark);
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .navegacion {
                flex-direction: column;
                gap: 1rem;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    
    <div class="container">
        <div class="leccion-container">
            <div class="leccion-header">
                <nav style="margin-bottom: 1rem;">
                    <a href="cursos.php" style="color: var(--secondary); text-decoration: none;">Cursos</a> &gt;
                    <a href="mi_curso.php?id=<?= $leccion['curso_id'] ?>" style="color: var(--secondary); text-decoration: none;">
                        <?= htmlspecialchars($leccion['curso_nombre']) ?>
                    </a> &gt;
                    <span style="color: #666;"><?= htmlspecialchars($leccion['modulo_titulo']) ?></span>
                </nav>
                
                <h1><?= htmlspecialchars($leccion['titulo']) ?></h1>
                
                <div class="meta-info">
                    <span>📚 Módulo: <?= htmlspecialchars($leccion['modulo_titulo']) ?></span>
                    <?php if($leccion['duracion'] > 0): ?>
                        <span>⏱️ Duración: <?= $leccion['duracion'] ?> minutos</span>
                    <?php endif; ?>
                    <span>
                        <?php if($leccion['completada']): ?>
                            <span style="color: var(--success);">✅ Completada</span>
                        <?php else: ?>
                            <span style="color: var(--accent);">📖 En progreso</span>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
            
            <?php if($leccion['completada']): ?>
                <div class="completada-info">
                    <strong>¡Felicidades!</strong> Has completado esta lección.
                </div>
            <?php endif; ?>
            
            <div class="leccion-content">
                <?php if($leccion['tipo'] === 'video' && $leccion['url_video']): ?>
                    <div class="video-container">
                        <iframe src="<?= htmlspecialchars($leccion['url_video']) ?>" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                        </iframe>
                    </div>
                <?php endif; ?>
                
                <?php if($leccion['archivo']): ?>
                    <div style="margin: 2rem 0;">
                        <a href="archivos/<?= htmlspecialchars($leccion['archivo']) ?>" 
                           class="btn" 
                           target="_blank" 
                           download>
                            📥 Descargar Material
                        </a>
                    </div>
                <?php endif; ?>
                
                <?php if($leccion['contenido']): ?>
                    <div>
                        <?= nl2br(htmlspecialchars($leccion['contenido'])) ?>
                    </div>
                <?php else: ?>
                    <p>El contenido de esta lección estará disponible pronto.</p>
                <?php endif; ?>
            </div>
            
            <?php if(!$leccion['completada']): ?>
                <form method="post" style="margin-top: 2rem;">
                    <button type="submit" name="marcar_completada" class="btn btn-success">
                        ✅ Marcar como Completada
                    </button>
                </form>
            <?php endif; ?>
            
            <div class="navegacion">
                <div>
                    <?php if($prev_leccion): ?>
                        <a href="leccion.php?id=<?= $prev_leccion['id'] ?>" class="btn btn-outline">
                            ← Lección Anterior
                        </a>
                    <?php endif; ?>
                </div>
                
                <div>
                    <a href="mi_curso.php?id=<?= $leccion['curso_id'] ?>" class="btn btn-outline">
                        📚 Volver al Curso
                    </a>
                </div>
                
                <div>
                    <?php if($next_leccion): ?>
                        <a href="leccion.php?id=<?= $next_leccion['id'] ?>" class="btn">
                            Siguiente Lección →
                        </a>
                    <?php else: ?>
                        <a href="mi_curso.php?id=<?= $leccion['curso_id'] ?>" class="btn btn-success">
                            🎓 Finalizar Módulo
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <p>&copy; <?= date('Y') ?> CyberAcademy. Todos los derechos reservados.</p>
        </div>
    </footer>
    
    <?php $conn->close(); ?>
</body>
</html>