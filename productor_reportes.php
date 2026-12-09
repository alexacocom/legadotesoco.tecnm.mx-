<?php
require 'auth.php';
requiere_rol(['productor', 'superadmin', 'admin']);

$id_user = $_SESSION['id_usuario'];

// 1. Calcular las ventas totales de ESTE productor (solo pedidos entregados)
$sql_ventas = "
    SELECT SUM(dp.cantidad * dp.precio_unitario) AS total_ventas, COUNT(DISTINCT p.id) AS total_pedidos
    FROM pedidos p
    JOIN detalle_pedido dp ON p.id = dp.pedido_id
    JOIN productos pr ON dp.producto_id = pr.id
    WHERE pr.productor_id = ? AND p.estado = 'Entregado'
";
$stmt_ventas = $conexion->prepare($sql_ventas);
$stmt_ventas->bind_param("i", $id_user);
$stmt_ventas->execute();
$stats_ventas = $stmt_ventas->get_result()->fetch_assoc();

$total_ventas = $stats_ventas['total_ventas'] ?? 0;
$total_pedidos = $stats_ventas['total_pedidos'] ?? 0;

// 2. Productos con bajo stock (menos de 5 unidades)
$stmt_stock = $conexion->prepare("SELECT nombre, stock FROM productos WHERE productor_id = ? AND stock <= 5 ORDER BY stock ASC");
$stmt_stock->bind_param("i", $id_user);
$stmt_stock->execute();
$productos_bajos = $stmt_stock->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Mis Reportes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor-app">
    <aside class="sidebar">
        <div class="logo">🌿 <span>Legado</span></div>
        <nav>
            <ul>
                <li><a href="productor.php">🌱 Mi Panel</a></li>
                <li><a href="productor_productos.php">📦 Mis Productos</a></li>
                <li><a href="productor_pedidos.php">🛒 Pedidos Recibidos</a></li>
                <li><a href="productor_reportes.php" class="activo">📊 Mis Reportes</a></li>
                <li><a href="mensaje_productor.php">💬 Mensajes</a></li>
                <li><a href="perfil.php">👤 Mi Perfil</a></li>
            </ul>
        </nav>
        <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
    </aside>

    <main class="contenido-principal">
        <div class="barra-superior"><h1>📊 Mis Reportes de Venta</h1></div>

        <!-- TARJETAS DE ESTADÍSTICAS -->
        <div class="grid-estadisticas" style="margin-bottom: 20px;">
            <div class="estadistica-card">
                <div class="icono">💰</div>
                <div class="info">
                    <h3>$<?= number_format($total_ventas, 2) ?></h3>
                    <p>Ingresos totales (Entregados)</p>
                </div>
            </div>
            <div class="estadistica-card">
                <div class="icono">✅</div>
                <div class="info">
                    <h3><?= $total_pedidos ?></h3>
                    <p>Pedidos completados con éxito</p>
                </div>
            </div>
        </div>

        <!-- TABLA DE ALERTA DE STOCK -->
        <div class="tarjeta">
            <h3>⚠️ Alerta de Inventario Bajo</h3>
            <p style="font-size: 13px; color: gray; margin-bottom: 15px;">Estos son tus productos que están a punto de agotarse (5 unidades o menos). Te recomendamos reabastecerlos.</p>
            
            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr><th>Producto</th><th>Stock Restante</th><th>Acción</th></tr>
                    </thead>
                    <tbody>
                        <?php if ($productos_bajos->num_rows > 0): ?>
                            <?php while($prod = $productos_bajos->fetch_assoc()): ?>
                                <tr>
                                    <td style="font-weight:bold; color:var(--verde-oscuro);"><?= htmlspecialchars($prod['nombre']) ?></td>
                                    <td>
                                        <span style="background:#ffcccc; color:#cc0000; padding:4px 10px; border-radius:10px; font-weight:bold;">
                                            <?= $prod['stock'] ?> uds.
                                        </span>
                                    </td>
                                    <td>
                                        <a href="productor_editar.php?id=<?= $prod['id'] ?>" style="color:var(--verde-principal); font-weight:600; text-decoration:none;">Actualizar Stock</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align:center; color:green;">¡Todo bien! Tienes stock suficiente de todos tus productos.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>