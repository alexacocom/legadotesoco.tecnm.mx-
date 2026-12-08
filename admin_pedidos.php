<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: login.php"); exit(); }

// 1. Lógica para cambiar el estado
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cambiar_estado'])) {
    $id_pedido = intval($_POST['id_pedido']);
    $nuevo_estado = $_POST['nuevo_estado'];
    
    // Actualizamos el estado en la base de datos
    $stmt = $conexion->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
    $stmt->bind_param("si", $nuevo_estado, $id_pedido);
    $stmt->execute();
    
    // Recargamos la página para ver el cambio reflejado
    header("Location: admin_pedidos.php");
    exit();
}

// 2. Obtener pedidos con el nombre del cliente
$sql = "SELECT p.*, u.nombre AS cliente, u.telefono FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id ORDER BY p.id DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Pedidos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-app">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="admin.php">🏠 Inicio</a></li>
                    <li><a href="admin_productos.php">📦 Productos</a></li>
                    <li><a href="admin_pedidos.php" class="activo">🛒 Pedidos</a></li>
                    <li><a href="admin_usuarios.php">👥 Usuarios</a></li>
                    <li><a href="admin_reportes.php">📊 Reportes</a></li>
                    <li><a href="admin_perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior">
                <h1>Gestión de Pedidos</h1>
            </div>

            <div class="tarjeta">
                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Número Pedido</th>
                                <th>Cliente (Contacto)</th>
                                <th>Producto(s) Pedido(s)</th>
                                <th>Total</th>
                                <th>Estado Actual</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($resultado->num_rows > 0): ?>
                                <?php while($p = $resultado->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong>#<?php echo $p['id']; ?></strong></td>
                                        
                                        <td>
                                            <strong style="color:var(--verde-oscuro);"><?php echo htmlspecialchars($p['cliente']); ?></strong><br>
                                            <small style="color:var(--cafe-grisaceo);">📱 <?php echo htmlspecialchars($p['telefono'] ?? 'Sin teléfono'); ?></small>
                                        </td>
                                        
                                        <td>
                                            <?php 
                                            $id_p = $p['id'];
                                            $detalles = $conexion->query("SELECT d.cantidad, pr.nombre FROM detalle_pedido d JOIN productos pr ON d.producto_id = pr.id WHERE d.pedido_id = $id_p");
                                            if ($detalles->num_rows > 0) {
                                                while($d = $detalles->fetch_assoc()){
                                                    echo "<span style='display:block; margin-bottom:3px;'>🔸 <strong>" . $d['cantidad'] . "</strong> x " . htmlspecialchars($d['nombre']) . "</span>";
                                                }
                                            } else {
                                                echo "<em>Sin productos</em>";
                                            }
                                            ?>
                                        </td>
                                        
                                        <td style="font-weight:bold; color:var(--verde-principal);">$<?php echo number_format($p['total'], 2); ?></td>
                                        
                                        <!-- Muestra la etiqueta con el color según el estado -->
                                        <td>
                                            <?php 
                                                // Clase CSS dinámica según el estado
                                                $clase_etiqueta = 'pendiente';
                                                if ($p['estado'] == 'En proceso') $clase_etiqueta = 'en-proceso';
                                                if ($p['estado'] == 'En camino') $clase_etiqueta = 'en-camino';
                                                if ($p['estado'] == 'Completado') $clase_etiqueta = 'completado';
                                            ?>
                                            <span class="etiqueta <?php echo $clase_etiqueta; ?>">
                                                <?php echo $p['estado']; ?>
                                            </span>
                                        </td>
                                        
                                        <!-- ACCIÓN: Selector para cambiar a cualquier estado -->
                                        <td>
                                            <form method="POST" style="margin:0; display:flex; gap:5px;">
                                                <input type="hidden" name="id_pedido" value="<?php echo $p['id']; ?>">
                                                
                                                <select name="nuevo_estado" style="padding:5px; border-radius:5px; border:1px solid #ddd; font-size:12px;">
                                                    <option value="Pendiente" <?php if($p['estado'] == 'Pendiente') echo 'selected'; ?>>Pendiente</option>
                                                    <option value="En proceso" <?php if($p['estado'] == 'En proceso') echo 'selected'; ?>>En proceso</option>
                                                    <option value="En camino" <?php if($p['estado'] == 'En camino') echo 'selected'; ?>>En camino</option>
                                                    <option value="Completado" <?php if($p['estado'] == 'Completado') echo 'selected'; ?>>Completado</option>
                                                </select>
                                                
                                                <button type="submit" name="cambiar_estado" class="btn btn-primario" style="padding:5px 10px; font-size:12px;">OK</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; padding:20px;">No hay pedidos registrados aún.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>