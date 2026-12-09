<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Consultas para las tarjetas de estadísticas
$total_productos = $conexion->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'];
$total_pedidos = $conexion->query("SELECT COUNT(*) as total FROM pedidos")->fetch_assoc()['total'];
$total_usuarios = $conexion->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'cliente'")->fetch_assoc()['total'];
$ventas_mes = $conexion->query("SELECT SUM(total) as total FROM pedidos WHERE MONTH(fecha_pedido) = MONTH(CURRENT_DATE())")->fetch_assoc()['total'] ?? 0;

// Últimos 4 pedidos
$pedidos_recientes = $conexion->query("SELECT p.*, u.nombre AS cliente FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id ORDER BY p.id DESC LIMIT 4");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Panel Administrador</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-app">
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="admin.php" class="activo">🏠 Inicio</a></li>
                    <li><a href="admin_productos.php">📦 Productos</a></li>
                    <li><a href="admin_pedidos.php">🛒 Pedidos</a></li>
                    <li><a href="admin_usuarios.php">👥 Usuarios</a></li>
                    <li><a href="admin_reportes.php">📊 Reportes</a></li>
                    <li><a href="admin_perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior">
                <h1>Inicio / Panel principal</h1>
                <div class="perfil-usuario">
                    <span>Administrador</span>
                    <img src="https://i.pravatar.cc/40?img=12" alt="Admin">
                </div>
            </div>

            <div class="tarjeta" style="background:var(--verde-oscuro); color:white; margin-bottom: 20px;">
                <h2>Bienvenido, Administrador</h2>
                <p style="font-size:13px; opacity:0.8;">Aquí tienes un resumen de lo que está pasando en tu tienda.</p>
            </div>

            <!-- ESTADÍSTICAS REALES -->
            <div class="grid-estadisticas">
                <div class="estadistica-card">
                    <div class="icono">📦</div>
                    <div class="info">
                        <h3><?php echo $total_productos; ?></h3>
                        <p>Total de productos</p>
                    </div>
                </div>
                <div class="estadistica-card">
                    <div class="icono">🛒</div>
                    <div class="info">
                        <h3><?php echo $total_pedidos; ?></h3>
                        <p>Pedidos totales</p>
                    </div>
                </div>
                <div class="estadistica-card">
                    <div class="icono">👥</div>
                    <div class="info">
                        <h3><?php echo $total_usuarios; ?></h3>
                        <p>Clientes registrados</p>
                    </div>
                </div>
                <div class="estadistica-card">
                    <div class="icono">💰</div>
                    <div class="info">
                        <h3>$<?php echo number_format($ventas_mes, 2); ?></h3>
                        <p>Ventas del mes</p>
                    </div>
                </div>
            </div>

            <!-- PEDIDOS RECIENTES REALES -->
            <div class="tarjeta">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                    <h3>Pedidos recientes</h3>
                    <a href="admin_pedidos.php" style="font-size:12px; color:var(--verde-principal); font-weight:600; text-decoration:none;">Ver todos →</a>
                </div>
                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Usuario</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($pedidos_recientes->num_rows > 0): ?>
                                <?php while($p = $pedidos_recientes->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $p['id']; ?></td>
                                        <td><?php echo $p['cliente']; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($p['fecha_pedido'])); ?></td>
                                        <td><span class="etiqueta <?php echo strtolower($p['estado']); ?>"><?php echo $p['estado']; ?></span></td>
                                        <td>$<?php echo number_format($p['total'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" style="text-align:center;">No hay pedidos aún.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>