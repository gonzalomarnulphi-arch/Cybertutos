<?php
session_start();
include 'conexion.php';

// Verificar que exista el ID del pedido
if(!isset($_GET['pedido_id'])) {
    header('Location: cursos.php');
    exit;
}

$pedido_id = intval($_GET['pedido_id']);

// Obtener información del pedido
$query = "SELECT p.*, u.usuario, pd.curso_id, pd.cantidad, pd.precio, c.nombre as curso_nombre 
          FROM pedidos p 
          JOIN usuario u ON p.usuario_id = u.id 
          JOIN pedido_detalles pd ON p.id = pd.pedido_id 
          JOIN curso c ON pd.curso_id = c.id 
          WHERE p.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $pedido_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0) {
    header('Location: cursos.php');
    exit;
}

$pedido_data = [];
while($row = $result->fetch_assoc()) {
    if(empty($pedido_data)) {
        $pedido_data = $row;
        $pedido_data['detalles'] = [];
    }
    $pedido_data['detalles'][] = [
        'curso_nombre' => $row['curso_nombre'],
        'cantidad' => $row['cantidad'],
        'precio' => $row['precio']
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pedido - CyberAcademy</title>
    <style>
        .confirmacion-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .confirmacion-mensaje {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .confirmacion-detalles {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .detalle-pedido {
            margin-bottom: 1.5rem;
        }
        
        .icono-exito {
            font-size: 4rem;
            color: #27ae60;
            margin-bottom: 1rem;
        }
        
        .btn-volver {
            display: inline-block;
            background: #2c3e50;
            color: white;
            padding: 1rem 2rem;
            border-radius: 4px;
            text-decoration: none;
            margin-top: 1rem;
        }
        
        .lista-cursos {
            list-style: none;
            padding: 0;
        }
        
        .lista-cursos li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }
    </style>
</head>
<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    
    <div class="confirmacion-container">
        <div class="confirmacion-mensaje">
            <div class="icono-exito">✓</div>
            <h1>¡Pedido Confirmado!</h1>
            <p>Gracias por tu compra. Tu pedido ha sido procesado exitosamente.</p>
            <p><strong>Número de pedido: #<?php echo str_pad($pedido_data['id'], 6, '0', STR_PAD_LEFT); ?></strong></p>
            
            <a href="perfil.php" class="btn-volver">Ver Mis Cursos</a>
            <a href="cursos.php" class="btn-volver" style="background: #3498db;">Seguir Explorando Cursos</a>
        </div>
        
        <div class="confirmacion-detalles">
            <h2>Detalles del Pedido</h2>
            
            <div class="detalle-pedido">
                <h3>Información del Pedido</h3>
                <p><strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($pedido_data['fecha_pedido'])); ?></p>
                <p><strong>Estado:</strong> <?php echo ucfirst($pedido_data['estado']); ?></p>
                <p><strong>Total:</strong> $<?php echo number_format($pedido_data['total'], 2); ?></p>
            </div>
            
            <div class="detalle-pedido">
                <h3>Cursos Adquiridos</h3>
                <ul class="lista-cursos">
                    <?php foreach($pedido_data['detalles'] as $detalle): ?>
                        <li>
                            <?php echo $detalle['curso_nombre']; ?> 
                            (x<?php echo $detalle['cantidad']; ?>) - 
                            $<?php echo number_format($detalle['precio'] * $detalle['cantidad'], 2); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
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