<?php
session_start();
include 'conexion.php';

// Verificar que el usuario esté logueado
if(!isset($_SESSION['usuario'])) {
    header('Location: login.php?redirect=checkout');
    exit;
}

// Verificar que el carrito no esté vacío
if(empty($_SESSION['carrito'])) {
    header('Location: carrito.php');
    exit;
}

// Calcular total
$total = 0;
foreach($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

// Obtener información del usuario
$usuario = $_SESSION['usuario'];
$user_result = $conn->query("SELECT u.*, p.nombre, p.apellido FROM usuario u JOIN persona p ON u.persona_id = p.id WHERE u.usuario = '$usuario'");
$user_data = $user_result->fetch_assoc();

// Procesar formulario de checkout
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errores = [];
    
    // Validar datos personales
    if(empty($_POST['nombre'])) {
        $errores[] = "El nombre es obligatorio";
    }
    
    if(empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email es obligatorio y debe tener un formato válido";
    }
    
    if(empty($_POST['direccion'])) {
        $errores[] = "La dirección es obligatoria";
    }
    
    // Validar datos de tarjeta
    if(empty($_POST['numero_tarjeta']) || !preg_match('/^\d{16}$/', str_replace(' ', '', $_POST['numero_tarjeta']))) {
        $errores[] = "El número de tarjeta debe tener 16 dígitos";
    }
    
    if(empty($_POST['nombre_tarjeta'])) {
        $errores[] = "El nombre en la tarjeta es obligatorio";
    }
    
    $mes_actual = date('m');
    $ano_actual = date('Y');
    $mes_expiracion = $_POST['mes_expiracion'] ?? '';
    $ano_expiracion = $_POST['ano_expiracion'] ?? '';
    
    if(empty($mes_expiracion) || empty($ano_expiracion) || 
       $ano_expiracion < $ano_actual || 
       ($ano_expiracion == $ano_actual && $mes_expiracion < $mes_actual)) {
        $errores[] = "La fecha de expiración debe ser válida y futura";
    }
    
    if(empty($_POST['cvv']) || !preg_match('/^\d{3,4}$/', $_POST['cvv'])) {
        $errores[] = "El CVV debe tener 3 o 4 dígitos";
    }
    
    // Si no hay errores, procesar el pago
    if(empty($errores)) {
        // Obtener ID del usuario
        $usuario_id = $user_data['id'];
        
        // Insertar pedido en la base de datos
        $fecha_pedido = date('Y-m-d H:i:s');
        $stmt = $conn->prepare("INSERT INTO pedidos (usuario_id, total, fecha_pedido, estado) VALUES (?, ?, ?, 'completado')");
        $stmt->bind_param("ids", $usuario_id, $total, $fecha_pedido);
        
        if($stmt->execute()) {
            $pedido_id = $stmt->insert_id;
            
            // Insertar detalles del pedido
            $stmt_detalle = $conn->prepare("INSERT INTO pedido_detalles (pedido_id, curso_id, cantidad, precio) VALUES (?, ?, ?, ?)");
            
            foreach($_SESSION['carrito'] as $item) {
                $stmt_detalle->bind_param("iiid", $pedido_id, $item['id'], $item['cantidad'], $item['precio']);
                $stmt_detalle->execute();
                
                // Inscribir automáticamente al usuario en el curso
                $check_inscripcion = $conn->prepare("SELECT id FROM curso_usuario WHERE usuario_id = ? AND curso_id = ?");
                $check_inscripcion->bind_param("ii", $usuario_id, $item['id']);
                $check_inscripcion->execute();
                
                if($check_inscripcion->get_result()->num_rows == 0) {
                    $stmt_inscripcion = $conn->prepare("INSERT INTO curso_usuario (usuario_id, curso_id, fecha_inscripcion) VALUES (?, ?, ?)");
                    $stmt_inscripcion->bind_param("iis", $usuario_id, $item['id'], $fecha_pedido);
                    $stmt_inscripcion->execute();
                }
            }
            
            // Limpiar carrito
            unset($_SESSION['carrito']);
            
            // Redirigir a confirmación
            header("Location: confirmacion.php?pedido_id=$pedido_id");
            exit;
        }
    }
}
?>
<?php
$page_title = "Checkout - Finalizar Compra | CyberAcademy";
include 'header.php';
?>

<section class="section">
    <div class="container">
        <h1 class="section-title">Finalizar Compra</h1>
        
        <div class="checkout-container">
            <div class="checkout-form">
                <?php if(!empty($errores)): ?>
                    <div class="error-message">
                        <h3>Errores en el formulario:</h3>
                        <ul>
                            <?php foreach($errores as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="post" id="checkoutForm">
                    <div class="form-section">
                        <h2>Información Personal</h2>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nombre">Nombre Completo *</label>
                                <input type="text" id="nombre" name="nombre" 
                                       value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : htmlspecialchars($user_data['nombre'] . ' ' . $user_data['apellido']); ?>" 
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : htmlspecialchars($user_data['correo']); ?>" 
                                       required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="direccion">Dirección de Facturación *</label>
                            <textarea id="direccion" name="direccion" rows="3" required><?php echo isset($_POST['direccion']) ? htmlspecialchars($_POST['direccion']) : ''; ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h2>Información de Pago</h2>
                        
                        <div class="form-group">
                            <label for="numero_tarjeta">Número de Tarjeta *</label>
                            <input type="text" id="numero_tarjeta" name="numero_tarjeta" 
                                   placeholder="1234 5678 9012 3456" 
                                   maxlength="19"
                                   value="<?php echo isset($_POST['numero_tarjeta']) ? htmlspecialchars($_POST['numero_tarjeta']) : ''; ?>" 
                                   required>
                            <div class="card-icons">
                                <span class="card-icon">💳</span>
                                <span class="card-icon">🔒</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="nombre_tarjeta">Nombre en la Tarjeta *</label>
                            <input type="text" id="nombre_tarjeta" name="nombre_tarjeta" 
                                   value="<?php echo isset($_POST['nombre_tarjeta']) ? htmlspecialchars($_POST['nombre_tarjeta']) : htmlspecialchars($user_data['nombre'] . ' ' . $user_data['apellido']); ?>" 
                                   required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="mes_expiracion">Mes de Expiración *</label>
                                <select id="mes_expiracion" name="mes_expiracion" required>
                                    <option value="">Mes</option>
                                    <?php for($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?php echo sprintf('%02d', $i); ?>" 
                                                <?php echo (isset($_POST['mes_expiracion']) && $_POST['mes_expiracion'] == sprintf('%02d', $i)) ? 'selected' : ''; ?>>
                                            <?php echo sprintf('%02d', $i); ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="ano_expiracion">Año de Expiración *</label>
                                <select id="ano_expiracion" name="ano_expiracion" required>
                                    <option value="">Año</option>
                                    <?php 
                                    $ano_actual = date('Y');
                                    for($i = $ano_actual; $i <= $ano_actual + 10; $i++): ?>
                                        <option value="<?php echo $i; ?>" 
                                                <?php echo (isset($_POST['ano_expiracion']) && $_POST['ano_expiracion'] == $i) ? 'selected' : ''; ?>>
                                            <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="cvv">CVV *</label>
                                <input type="text" id="cvv" name="cvv" 
                                       placeholder="123" 
                                       maxlength="4"
                                       value="<?php echo isset($_POST['cvv']) ? htmlspecialchars($_POST['cvv']) : ''; ?>" 
                                       required>
                                <small>3 o 4 dígitos en el reverso de la tarjeta</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h2>Método de Pago</h2>
                        <div class="payment-methods">
                            <label class="payment-method">
                                <input type="radio" name="metodo_pago" value="tarjeta" checked>
                                <span class="payment-icon">💳</span>
                                <span>Tarjeta de Crédito/Débito</span>
                            </label>
                            
                            <label class="payment-method">
                                <input type="radio" name="metodo_pago" value="paypal">
                                <span class="payment-icon">🔵</span>
                                <span>PayPal</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="carrito.php" class="btn btn-outline">← Volver al Carrito</a>
                        <button type="submit" class="btn btn-success">
                            🛍️ Completar Compra - $<?php echo number_format($total, 2); ?>
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="order-summary">
                <h2>Resumen del Pedido</h2>
                
                <div class="order-items">
                    <?php foreach($_SESSION['carrito'] as $item): ?>
                        <div class="order-item">
                            <div class="item-image" style="background-image: url('<?php echo $item['imagen']; ?>')"></div>
                            <div class="item-details">
                                <h4><?php echo $item['nombre']; ?></h4>
                                <p>Cantidad: <?php echo $item['cantidad']; ?></p>
                            </div>
                            <div class="item-price">
                                $<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-totals">
                    <div class="total-line">
                        <span>Subtotal:</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="total-line">
                        <span>Impuestos (0%):</span>
                        <span>$0.00</span>
                    </div>
                    <div class="total-line grand-total">
                        <span>Total:</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
                
                <div class="security-notice">
                    <div class="security-icon">🔒</div>
                    <p>Tu información de pago está protegida con encriptación SSL</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.checkout-container {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 3rem;
    max-width: 1400px;
    margin: 0 auto;
}

.checkout-form {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.order-summary {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    height: fit-content;
    position: sticky;
    top: 2rem;
}

.form-section {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid #eee;
}

.form-section h2 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    font-size: 1.3rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-row-3 {
    grid-template-columns: 1fr 1fr 1fr;
}

.card-icons {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.card-icon {
    font-size: 1.2rem;
}

.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.payment-method {
    display: flex;
    align-items: center;
    padding: 1rem;
    border: 2px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s;
}

.payment-method:hover {
    border-color: var(--secondary-color);
}

.payment-method input[type="radio"]:checked + .payment-icon {
    background: var(--secondary-color);
}

.payment-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    transition: background 0.3s;
}

.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid #eee;
}

.order-items {
    margin-bottom: 2rem;
}

.order-item {
    display: flex;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid #eee;
}

.order-item:last-child {
    border-bottom: none;
}

.item-image {
    width: 60px;
    height: 40px;
    background-size: cover;
    background-position: center;
    border-radius: 4px;
    margin-right: 1rem;
}

.item-details {
    flex: 1;
}

.item-details h4 {
    margin: 0 0 0.3rem 0;
    font-size: 0.9rem;
}

.item-details p {
    margin: 0;
    font-size: 0.8rem;
    color: #666;
}

.item-price {
    font-weight: bold;
    color: var(--primary-color);
}

.order-totals {
    border-top: 2px solid #eee;
    padding-top: 1rem;
}

.total-line {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.grand-total {
    font-size: 1.2rem;
    font-weight: bold;
    color: var(--primary-color);
    border-top: 1px solid #eee;
    padding-top: 0.5rem;
    margin-top: 0.5rem;
}

.security-notice {
    display: flex;
    align-items: center;
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 4px;
    margin-top: 1rem;
}

.security-icon {
    font-size: 1.5rem;
    margin-right: 1rem;
}

.security-notice p {
    margin: 0;
    font-size: 0.9rem;
    color: #666;
}

.error-message {
    background: #f8d7da;
    color: #721c24;
    padding: 1rem;
    border-radius: 4px;
    margin-bottom: 2rem;
    border-left: 4px solid #dc3545;
}

.error-message ul {
    margin: 0.5rem 0 0 1rem;
}

@media (max-width: 968px) {
    .checkout-container {
        grid-template-columns: 1fr;
    }
    
    .order-summary {
        position: static;
    }
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 1rem;
    }
    
    .form-actions .btn {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Formatear número de tarjeta
    const numeroTarjeta = document.getElementById('numero_tarjeta');
    numeroTarjeta.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ');
        e.target.value = formattedValue || value;
    });
    
    // Validar CVV
    const cvv = document.getElementById('cvv');
    cvv.addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    });
    
    // Validar formulario antes de enviar
    const form = document.getElementById('checkoutForm');
    form.addEventListener('submit', function(e) {
        const numeroTarjetaValue = numeroTarjeta.value.replace(/\s+/g, '');
        if (numeroTarjetaValue.length !== 16) {
            e.preventDefault();
            alert('El número de tarjeta debe tener 16 dígitos');
            numeroTarjeta.focus();
            return;
        }
        
        if (cvv.value.length < 3) {
            e.preventDefault();
            alert('El CVV debe tener al menos 3 dígitos');
            cvv.focus();
            return;
        }
    });
});
</script>

<?php include 'footer.php'; ?>