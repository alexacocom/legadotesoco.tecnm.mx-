<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }

$busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT p.*, c.nombre AS categoria_nombre FROM productos p JOIN categorias c ON p.categoria_id = c.id";
if ($busqueda !== '') {
    $sql .= " WHERE p.nombre LIKE '%$busqueda%'";
}
$sql .= " ORDER BY p.id DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Productos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-app">
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="index.php">🏠 Inicio</a></li>
                    <li><a href="productos.php" class="activo">📦 Productos</a></li>
                    <li><a href="mis_pedidos.php">🛒 Mis pedidos</a></li>
                    <li><a href="carrito.php">🛍️ Carrito</a></li>
                    <li><a href="favoritos.php">❤️ Favoritos</a></li>
                    <li><a href="chat.php">💬 Chat</a></li>
                    <li><a href="perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior">
                <h1>Lista de productos</h1>
                <div class="perfil-usuario">
                    <span><?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                    <img src="https://i.pravatar.cc/40?img=5" alt="Perfil">
                </div>
            </div>

            <div class="tarjeta" style="margin-bottom: 20px;">
                <form method="GET" style="display:flex; gap:10px;">
                    <input type="text" name="q" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar productos..." style="flex:1; padding:10px; border-radius:8px; border:1px solid #ddd;">
                    <button type="submit" class="btn btn-primario">Buscar</button>
                </form>
            </div>

            <div class="grid-productos">
                <?php if ($resultado && $resultado->num_rows > 0): ?>
                    <?php while($prod = $resultado->fetch_assoc()): ?>
                        <div class="producto-card">
                            <img src="<?php echo !empty($prod['imagen']) ? $prod['imagen'] : 'https://via.placeholder.com/400'; ?>" alt="<?php echo $prod['nombre']; ?>">
                            <div class="producto-info">
                                <h4><?php echo $prod['nombre']; ?></h4>
                                <div class="precio">$<?php echo number_format($prod['precio'], 2); ?></div>
                                <div class="unidad" style="margin-bottom:10px;"><?php echo $prod['categoria_nombre']; ?></div>
                                <a href="detalle.php?id=<?php echo $prod['id']; ?>" class="btn btn-secundario btn-bloque" style="text-decoration:none;">Ver detalle</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="grid-column: 1/-1; text-align:center;">No se encontraron productos.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>