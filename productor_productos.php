<?php
require 'auth.php';
requiere_rol(['productor', 'superadmin', 'admin']);

$id_user = $_SESSION['id_usuario'];
$rol = $_SESSION['rol'];

// Si es productor, solo ve sus productos. Si es admin, ve todos.
if ($rol === 'productor') {
    $stmt = $conexion->prepare("SELECT p.*, c.nombre AS categoria_nombre FROM productos p JOIN categorias c ON p.categoria_id = c.id WHERE p.productor_id = ? ORDER BY p.id DESC");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = $conexion->query("SELECT p.*, c.nombre AS categoria_nombre FROM productos p JOIN categorias c ON p.categoria_id = c.id ORDER BY p.id DESC");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Mis Productos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor-app">
    <aside class="sidebar">
        <div class="logo">🌿 <span>Legado</span></div>
        <nav>
            <ul>
                <li><a href="productor.php">🌱 Mi Panel</a></li>
                <li><a href="productor_productos.php" class="activo">📦 Mis Productos</a></li>
                <li><a href="productor_pedidos.php">🛒 Pedidos Recibidos</a></li>
<li><a href="productor_reportes.php">📊 Mis Reportes</a></li>
<li><a href="mensaje_productor.php">💬 Mensajes</a></li>
                <li><a href="perfil.php">👤 Mi Perfil</a></li>
            </ul>
        </nav>
        <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
    </aside>

    <main class="contenido-principal">
        <div class="barra-superior">
            <h1>📦 Mis Productos</h1>
            <!-- Reutilizamos el agregar, pero asegúrate de que al guardar se asigne el productor_id -->
<!-- Cámbialo por esto: -->
<a href="productor_agregar.php" class="btn btn-primario" style="text-decoration:none;">+ Agregar producto</a>        </div>

        <div class="tarjeta">
            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Imagen</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado && $resultado->num_rows > 0): ?>
                            <?php while($prod = $resultado->fetch_assoc()): ?>
                                <tr>
                                    <td><img src="<?= !empty($prod['imagen']) ? htmlspecialchars($prod['imagen']) : 'https://via.placeholder.com/50' ?>" style="width:45px; height:45px; border-radius:8px; object-fit:cover;"></td>
                                    <td><?= htmlspecialchars($prod['nombre']) ?></td>
                                    <td><?= htmlspecialchars($prod['categoria_nombre']) ?></td>
                                    <td>$<?= number_format($prod['precio'], 2) ?></td>
                                    <td><?= $prod['stock'] ?></td>
                                    <td>
                                        <a href="admin_editar.php?id=<?= $prod['id'] ?>" style="text-decoration:none; font-size:18px; margin-right:10px;">✏️</a>
                                        <a href="admin_eliminar.php?id=<?= $prod['id'] ?>" style="text-decoration:none; font-size:18px;" onclick="return confirm('¿Eliminar producto?')">🗑️</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center;">No tienes productos registrados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>