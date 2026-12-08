<?php
session_start();
require 'conexion.php';

// Verificación de seguridad: Solo el admin puede entrar
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Consultamos todos los productos con el nombre de su categoría
$sql = "SELECT p.*, c.nombre AS categoria_nombre 
        FROM productos p 
        INNER JOIN categorias c ON p.categoria_id = c.id 
        ORDER BY p.id DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legado - Gestión de Productos</title>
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
                    <li><a href="admin_productos.php" class="activo">📦 Productos</a></li>
                    <li><a href="admin_pedidos.php">🛒 Pedidos</a></li>
                    <li><a href="admin_usuarios.php">👥 Usuarios</a></li>
                    <li><a href="admin_reportes.php">📊 Reportes</a></li>
                    <li><a href="admin_perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="contenido-principal">
            <div class="barra-superior">
                <h1>Gestión de Productos</h1>
                <!-- Botón para agregar nuevo producto -->
                <a href="admin_agregar.php" class="btn btn-primario" style="text-decoration:none;">+ Agregar producto</a>
            </div>

            <div class="tarjeta">
                <!-- Barra de búsqueda visual (opcional) -->
                <div style="margin-bottom: 15px;">
                    <input type="text" placeholder="🔍 Buscar productos..." style="padding: 10px; border-radius: 8px; border: 1px solid #ddd; width: 100%; max-width: 300px;">
                </div>

                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($resultado && $resultado->num_rows > 0): ?>
                                <?php while($prod = $resultado->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo !empty($prod['imagen']) ? htmlspecialchars($prod['imagen']) : 'https://via.placeholder.com/50x50?text=Img'; ?>" alt="<?php echo htmlspecialchars($prod['nombre']); ?>" style="width: 45px; height: 45px; border-radius: 8px; object-fit: cover;">
                                        </td>
                                        <td style="font-weight: 600; color: var(--verde-oscuro);"><?php echo htmlspecialchars($prod['nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($prod['categoria_nombre']); ?></td>
                                        <td>$<?php echo number_format($prod['precio'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($prod['stock']); ?></td>
                                        <td>
                                            <div style="display: flex; gap: 10px;">
                                                <!-- Botón Editar -->
                                                <a href="admin_editar.php?id=<?php echo $prod['id']; ?>" title="Editar" style="text-decoration:none; font-size: 18px;">✏️</a>
                                                
                                                <!-- Botón Eliminar (con confirmación) -->
                                                <a href="admin_eliminar.php?id=<?php echo $prod['id']; ?>" title="Eliminar" style="text-decoration:none; font-size: 18px;" onclick="return confirm('¿Estás seguro de que deseas eliminar el producto: <?php echo htmlspecialchars($prod['nombre']); ?>?')">🗑️</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; padding: 20px;">No hay productos registrados. Haz clic en "+ Agregar producto" para crear el primero.</td>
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