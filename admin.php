<?php
session_start();
include 'conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Obtener información del usuario
$usuario = $_SESSION['usuario'];
$user_result = $conn->query("SELECT rol FROM usuario WHERE usuario = '$usuario'");
$user_data = $user_result->fetch_assoc();

if ($user_data['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Estadísticas para el dashboard
$stats = [];
$stats['total_usuarios'] = $conn->query("SELECT COUNT(*) as total FROM usuario")->fetch_assoc()['total'];
$stats['total_cursos'] = $conn->query("SELECT COUNT(*) as total FROM curso")->fetch_assoc()['total'];
$stats['total_pedidos'] = $conn->query("SELECT COUNT(*) as total FROM pedidos")->fetch_assoc()['total'];
$stats['ingresos_totales'] = $conn->query("SELECT COALESCE(SUM(total), 0) as total FROM pedidos")->fetch_assoc()['total'];

// Obtener últimos pedidos
$ultimos_pedidos = $conn->query("
    SELECT p.*, u.usuario 
    FROM pedidos p 
    JOIN usuario u ON p.usuario_id = u.id 
    ORDER BY p.fecha_pedido DESC 
    LIMIT 5
");

// Obtener postulaciones de profesores pendientes
$postulaciones_pendientes = $conn->query("
    SELECT pp.*, u.usuario, p.nombre, p.apellido 
    FROM postulaciones_profesores pp 
    JOIN usuario u ON pp.usuario_id = u.id 
    JOIN persona p ON u.persona_id = p.id 
    WHERE pp.estado = 'pendiente'
");
?>
<?php
$page_title = "Panel de Administración | CyberAcademy";
include 'header.php';
?>

<section class="section">
    <div class="container">
        <div class="admin-header">
            <h1>Panel de Administración</h1>
            <p>Bienvenido, Administrador</p>
        </div>

        <!-- Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <h3><?php echo $stats['total_usuarios']; ?></h3>
                    <p>Total Usuarios</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-info">
                    <h3><?php echo $stats['total_cursos']; ?></h3>
                    <p>Total Cursos</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">🛒</div>
                <div class="stat-info">
                    <h3><?php echo $stats['total_pedidos']; ?></h3>
                    <p>Total Pedidos</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-info">
                    <h3>$<?php echo number_format($stats['ingresos_totales'], 2); ?></h3>
                    <p>Ingresos Totales</p>
                </div>
            </div>
        </div>

        <div class="admin-grid">
            <!-- Últimos Pedidos -->
            <div class="admin-card">
                <h2>Últimos Pedidos</h2>
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Total</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($pedido = $ultimos_pedidos->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $pedido['id']; ?></td>
                                <td><?php echo htmlspecialchars($pedido['usuario']); ?></td>
                                <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($pedido['fecha_pedido'])); ?></td>
                                <td><span class="status-badge status-<?php echo $pedido['estado']; ?>"><?php echo ucfirst($pedido['estado']); ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <a href="admin_pedidos.php" class="btn btn-outline">Ver Todos los Pedidos</a>
            </div>

            <!-- Postulaciones Pendientes -->
            <div class="admin-card">
                <h2>Postulaciones de Profesores</h2>
                <?php if($postulaciones_pendientes->num_rows > 0): ?>
                    <div class="postulaciones-list">
                        <?php while($postulacion = $postulaciones_pendientes->fetch_assoc()): ?>
                        <div class="postulacion-item">
                            <div class="postulacion-info">
                                <h4><?php echo htmlspecialchars($postulacion['nombre'] . ' ' . $postulacion['apellido']); ?></h4>
                                <p><strong>Especialidad:</strong> <?php echo htmlspecialchars($postulacion['especialidad']); ?></p>
                                <p><strong>Experiencia:</strong> <?php echo $postulacion['experiencia']; ?> años</p>
                            </div>
                            <div class="postulacion-actions">
                                <a href="admin_postulacion_detalle.php?id=<?php echo $postulacion['id']; ?>" class="btn btn-sm">Revisar</a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p>No hay postulaciones pendientes.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <div class="admin-card">
            <h2>Acciones Rápidas</h2>
            <div class="quick-actions">
                <a href="admin_usuarios.php" class="quick-action">
                    <span class="action-icon">👥</span>
                    <span>Gestionar Usuarios</span>
                </a>
                <a href="admin_cursos.php" class="quick-action">
                    <span class="action-icon">📚</span>
                    <span>Gestionar Cursos</span>
                </a>
                <a href="admin_pedidos.php" class="quick-action">
                    <span class="action-icon">🛒</span>
                    <span>Ver Pedidos</span>
                </a>
                <a href="admin_postulaciones.php" class="quick-action">
                    <span class="action-icon">👨‍🏫</span>
                    <span>Postulaciones</span>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.admin-header {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
    text-align: center;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 1rem;
}

.stat-icon {
    font-size: 2.5rem;
}

.stat-info h3 {
    margin: 0;
    font-size: 1.8rem;
    color: var(--primary-color);
}

.stat-info p {
    margin: 0;
    color: #666;
}

.admin-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

.admin-card {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.table-container {
    overflow-x: auto;
    margin-bottom: 1rem;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
}

.admin-table th,
.admin-table td {
    padding: 0.75rem;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.admin-table th {
    background: #f8f9fa;
    font-weight: bold;
}

.status-badge {
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
}

.status-completado {
    background: #d4edda;
    color: #155724;
}

.status-pendiente {
    background: #fff3cd;
    color: #856404;
}

.status-cancelado {
    background: #f8d7da;
    color: #721c24;
}

.postulaciones-list {
    max-height: 300px;
    overflow-y: auto;
}

.postulacion-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid #eee;
}

.postulacion-item:last-child {
    border-bottom: none;
}

.postulacion-info h4 {
    margin: 0 0 0.5rem 0;
}

.postulacion-info p {
    margin: 0.2rem 0;
    font-size: 0.9rem;
    color: #666;
}

.btn-sm {
    padding: 0.4rem 0.8rem;
    font-size: 0.8rem;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.quick-action {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 8px;
    text-decoration: none;
    color: var(--text-color);
    transition: all 0.3s;
    text-align: center;
}

.quick-action:hover {
    background: var(--secondary-color);
    color: white;
    transform: translateY(-2px);
}

.action-icon {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

@media (max-width: 968px) {
    .admin-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-actions {
        grid-template-columns: 1fr;
    }
    
    .postulacion-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
}
</style>

<?php include 'footer.php'; ?>