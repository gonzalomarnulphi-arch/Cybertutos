<?php
session_start();
include 'conexion.php';

// Agregar producto al carrito
if(isset($_POST['agregar_carrito'])) {
    $curso_id = $_POST['curso_id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $imagen = $_POST['imagen'];
    
    // Inicializar carrito si no existe
    if(!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
    
    // Verificar si el curso ya está en el carrito
    $en_carrito = false;
    foreach($_SESSION['carrito'] as &$item) {
        if($item['id'] == $curso_id) {
            $item['cantidad'] += 1;
            $en_carrito = true;
            break;
        }
    }
    
    // Si no está en el carrito, agregarlo
    if(!$en_carrito) {
        $_SESSION['carrito'][] = [
            'id' => $curso_id,
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => 1,
            'imagen' => $imagen
        ];
    }
    
    $_SESSION['mensaje'] = "Curso agregado al carrito";
    header('Location: carrito.php');
    exit;
}

// Eliminar producto del carrito
if(isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];
    
    foreach($_SESSION['carrito'] as $indice => $item) {
        if($item['id'] == $id_eliminar) {
            unset($_SESSION['carrito'][$indice]);
            break;
        }
    }
    
    // Reindexar array
    $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    $_SESSION['mensaje'] = "Curso eliminado del carrito";
    header('Location: carrito.php');
    exit;
}

// Actualizar cantidad
if(isset($_POST['actualizar_cantidad'])) {
    $curso_id = $_POST['curso_id'];
    $cantidad = $_POST['cantidad'];
    
    foreach($_SESSION['carrito'] as &$item) {
        if($item['id'] == $curso_id) {
            $item['cantidad'] = $cantidad;
            break;
        }
    }
    
    $_SESSION['mensaje'] = "Carrito actualizado";
    header('Location: carrito.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - CyberAcademy</title>
    <style>
        .carrito-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .carrito-item {
            display: flex;
            background: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            align-items: center;
        }
        
        .carrito-imagen {
            width: 120px;
            height: 80px;
            background-size: cover;
            background-position: center;
            border-radius: 4px;
            margin-right: 1rem;
        }
        
        .carrito-info {
            flex-grow: 1;
        }
        
        .carrito-precio {
            font-weight: bold;
            color: #2c3e50;
            font-size: 1.1rem;
        }
        
        .carrito-cantidad {
            display: flex;
            align-items: center;
            margin: 0.5rem 0;
        }
        
        .carrito-cantidad input {
            width: 60px;
            text-align: center;
            margin: 0 0.5rem;
            padding: 0.25rem;
        }
        
        .carrito-total {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: right;
            margin-top: 2rem;
        }
        
        .btn-eliminar {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-checkout {
            background: #2c3e50;
            color: white;
            padding: 1rem 2rem;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
            margin-top: 1rem;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
        }
        
        .mensaje {
            padding: 1rem;
            background: #d4edda;
            color: #155724;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        
        .carrito-vacio {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .acciones-carrito {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    
    <div class="carrito-container">
        <h1>Carrito de Compras</h1>
        
        <?php if(isset($_SESSION['mensaje'])): ?>
            <div class="mensaje"><?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?></div>
        <?php endif; ?>
        
        <?php if(empty($_SESSION['carrito'])): ?>
            <div class="carrito-vacio">
                <h2>Tu carrito está vacío</h2>
                <p>Explora nuestros cursos y agrega algunos a tu carrito.</p>
                <a href="cursos.php" class="btn">Ver Cursos</a>
            </div>
        <?php else: ?>
            <?php 
            $total = 0;
            foreach($_SESSION['carrito'] as $item): 
                $subtotal = $item['precio'] * $item['cantidad'];
                $total += $subtotal;
            ?>
            <div class="carrito-item">
                <div class="carrito-imagen" style="background-image: url('<?php echo $item['imagen']; ?>')"></div>
                <div class="carrito-info">
                    <h3><?php echo $item['nombre']; ?></h3>
                    <div class="carrito-precio">$<?php echo number_format($item['precio'], 2); ?></div>
                    <form method="post" class="carrito-cantidad">
                        <span>Cantidad:</span>
                        <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>" min="1">
                        <input type="hidden" name="curso_id" value="<?php echo $item['id']; ?>">
                        <button type="submit" name="actualizar_cantidad">Actualizar</button>
                    </form>
                    <div class="carrito-subtotal">Subtotal: $<?php echo number_format($subtotal, 2); ?></div>
                </div>
                <div>
                    <a href="carrito.php?eliminar=<?php echo $item['id']; ?>" class="btn-eliminar">Eliminar</a>
                </div>
            </div>
            <?php endforeach; ?>
            
            <div class="carrito-total">
                <h2>Total: $<?php echo number_format($total, 2); ?></h2>
                <div class="acciones-carrito">
                    <a href="cursos.php" class="btn">Seguir Comprando</a>
                    <?php if(isset($_SESSION['usuario'])): ?>
                        <a href="checkout.php" class="btn-checkout">Proceder al Pago</a>
                    <?php else: ?>
                        <a href="login.php?redirect=checkout" class="btn-checkout">Iniciar Sesión para Comprar</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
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