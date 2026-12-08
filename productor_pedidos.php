<?php
require 'auth.php';
requiere_rol(['productor', 'superadmin', 'admin']);

$id_user = $_SESSION['id_usuario'];

// Consulta para ver los pedidos que incluyen productos de este productor
$sql = "SELECT DISTINCT p.id AS pedido_id, p.fecha_pedido, p.estado, p.total, u.nombre AS cliente 
        FROM pedidos p 
        JOIN detalle_pedido dp ON p.id = dp.pedido_id 
        JOIN productos pr ON dp.producto_id = pr.id 
        JOIN usuarios u ON p.usuario_id = u.id
        WHERE pr.productor_id = ? 
        ORDER BY p.fecha_pedido DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Pedidos Recibidos</title>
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
                <li><a href="productor_pedidos.php" class="activo">🛒 Pedidos Recibidos</a></li>
                <li><a href="perfil.php">👤 Mi Perfil</a></li>
            </ul>
        </nav>
        <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
    </aside>

    <main class="contenido-principal">
        <div class="barra-superior"><h1>🛒 Pedidos Recibidos</h1></div>
        <div class="tarjeta">
            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr><th>Pedido</th><th>Cliente</th><th>Fecha</th><th>Estado</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado->num_rows > 0): ?>
                            <?php while($pedido = $resultado->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?= $pedido['pedido_id'] ?></td>
                                    <td><?= htmlspecialchars($pedido['cliente']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($pedido['fecha_pedido'])) ?></td>
                                    <td><span class="etiqueta <?= strtolower($pedido['estado']) ?>"><?= $pedido['estado'] ?></span></td>
                                    <td>$<?= number_format($pedido['total'], 2) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align:center;">No has recibido pedidos aún.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>