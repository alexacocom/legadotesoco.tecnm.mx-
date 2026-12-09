<?php
require 'auth.php';
requiere_rol(['productor', 'superadmin', 'admin']);

$id_user = $_SESSION['id_usuario'];

// Si el productor envía el formulario para cambiar el estado
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cambiar_estado'])) {
    $id_pedido = intval($_POST['pedido_id']);
    $nuevo_estado = $_POST['estado'];
    
    // Estados permitidos
    $estados_validos = ['Pendiente', 'En proceso', 'En camino', 'Entregado'];
    
    if (in_array($nuevo_estado, $estados_validos)) {
        // Actualizamos el estado asegurándonos de que el pedido le pertenece a este productor
        // (Para evitar que un productor modifique pedidos que no son suyos)
        $stmt_update = $conexion->prepare("
            UPDATE pedidos p 
            JOIN detalle_pedido dp ON p.id = dp.pedido_id 
            JOIN productos pr ON dp.producto_id = pr.id 
            SET p.estado = ? 
            WHERE p.id = ? AND pr.productor_id = ?
        ");
        $stmt_update->bind_param("sii", $nuevo_estado, $id_pedido, $id_user);
        $stmt_update->execute();
        
        // Recargar la página para ver el cambio
        header("Location: productor_pedidos.php");
        exit();
    }
}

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
                <li><a href="productor_reportes.php">📊 Mis Reportes</a></li>
                <li><a href="mensaje_productor.php">💬 Mensajes</a></li>
                <li><a href="perfil.php">👤 Mi Perfil</a></li>
            </ul>
        </nav>
        <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
    </aside>

    <main class="contenido-principal">
        <div class="barra-superior"><h1>🛒 Pedidos Recibidos</h1></div>
        
        <?php if (isset($_GET['success'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align:center;">
                ¡Estado del pedido actualizado con éxito!
            </div>
        <?php endif; ?>

        <div class="tarjeta">
            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado Actual</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado->num_rows > 0): ?>
                            <?php while($pedido = $resultado->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?= $pedido['pedido_id'] ?></td>
                                    <td><?= htmlspecialchars($pedido['cliente']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($pedido['fecha_pedido'])) ?></td>
                                    <td>$<?= number_format($pedido['total'], 2) ?></td>
                                    <td>
                                        <span class="etiqueta <?= strtolower($pedido['estado']) ?>">
                                            <?= htmlspecialchars($pedido['estado']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <!-- FORMULARIO PARA CAMBIAR EL ESTADO -->
                                        <form method="POST" style="display:flex; gap:5px; align-items:center;">
                                            <input type="hidden" name="pedido_id" value="<?= $pedido['pedido_id'] ?>">
                                            <select name="estado" style="padding:5px; border-radius:5px; border:1px solid #ddd; font-size:12px;">
                                                <option value="Pendiente" <?= $pedido['estado'] == 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                                <option value="En proceso" <?= $pedido['estado'] == 'En proceso' ? 'selected' : '' ?>>En proceso</option>
                                                <option value="En camino" <?= $pedido['estado'] == 'En camino' ? 'selected' : '' ?>>En camino</option>
                                                <option value="Entregado" <?= $pedido['estado'] == 'Entregado' ? 'selected' : '' ?>>Entregado</option>
                                            </select>
                                            <button type="submit" name="cambiar_estado" class="btn btn-primario" style="padding:5px 10px; font-size:12px;">OK</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center; padding:20px;">No has recibido pedidos aún.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>