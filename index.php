<?php
session_start();
require 'conexion.php';

// Si no hay sesión, lo mandamos al login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
$nombre_usuario = $_SESSION['usuario'];

// Consultamos los 4 productos más recientes e incluimos el nombre del productor
$sql = "SELECT p.*, c.nombre AS categoria_nombre, u.nombre AS productor_nombre 
        FROM productos p 
        INNER JOIN categorias c ON p.categoria_id = c.id 
        LEFT JOIN usuarios u ON p.productor_id = u.id
        ORDER BY p.id DESC LIMIT 4";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legado - Inicio</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-app">
        <!-- SIDEBAR ACTUALIZADO -->
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="index.php" class="activo">🏠 Inicio</a></li>
                    <li><a href="productos.php">📦 Productos</a></li>
                    <li><a href="mis_pedidos.php">🛒 Mis pedidos</a></li>
                    <li><a href="carrito.php">🛍️ Carrito</a></li>
                    <li><a href="favoritos.php">❤️ Favoritos</a></li>
                    <li><a href="mensaje_cliente.php">💬 Mensajes</a></li>
                    <li><a href="perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="contenido-principal">
            <!-- Barra Superior -->
            <div class="barra-superior">
                <h1>Inicio / Dashboard</h1>
                <div class="perfil-usuario">
                    <span><?php echo htmlspecialchars($nombre_usuario); ?></span>
                    <img src="https://i.pravatar.cc/40?img=5" alt="Perfil">
                </div>
            </div>

            <!-- Banner de Bienvenida -->
            <div class="banner-bienvenida">
                <div>
                    <h2>¡Hola, <?php echo htmlspecialchars($nombre_usuario); ?>!</h2>
                    <p>Bienvenida a Legado, el mercado de Tesoco</p>
                </div>
                <div class="buscador">
                    <form action="productos.php" method="GET" style="display:flex; align-items:center; gap:10px; width:100%;">
                        <span>🔍</span>
                        <input type="text" name="q" placeholder="Buscar productos, categorías o vendedores...">
                    </form>
                </div>
            </div>

            <!-- Categorías (Por ahora son estáticas visualmente) -->
            <div class="tarjeta">
                <h3>Categorías</h3>
                <div class="grid-categorias">
                    <a href="productos.php" class="categoria-item" style="text-decoration:none;"><span class="icono">🍎</span><span>Frutas</span></a>
                    <a href="productos.php" class="categoria-item" style="text-decoration:none;"><span class="icono">🥬</span><span>Verduras</span></a>
                    <a href="productos.php" class="categoria-item" style="text-decoration:none;"><span class="icono">🌿</span><span>Plantas medicinales</span></a>
                    <a href="productos.php" class="categoria-item" style="text-decoration:none;"><span class="icono">🌱</span><span>Plantas alimenticias</span></a>
                    <a href="productos.php" class="categoria-item" style="text-decoration:none;"><span class="icono">📦</span><span>Otros productos</span></a>
                </div>
            </div>

            <!-- Productos Dinámicos -->
            <div class="tarjeta">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <h3>Productos destacados</h3>
                    <a href="productos.php" style="font-size:12px; color:var(--verde-principal); font-weight:600; text-decoration:none;">Ver todos</a>
                </div>
                <div class="grid-productos">
                    <?php if ($resultado && $resultado->num_rows > 0): ?>
                        <?php while($producto = $resultado->fetch_assoc()): ?>
                            <div class="producto-card">
                                <img src="<?php echo !empty($producto['imagen']) ? htmlspecialchars($producto['imagen']) : 'https://via.placeholder.com/400x300?text=Sin+Imagen'; ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                <div class="producto-info">
                                    <h4><?php echo htmlspecialchars($producto['nombre']); ?></h4>
                                    <div class="precio">$<?php echo number_format($producto['precio'], 2); ?></div>
                                    <div class="unidad" style="margin-bottom:5px;"><?php echo htmlspecialchars($producto['categoria_nombre']); ?></div>
                                    
                                    <!-- AQUÍ ESTÁ EL NOMBRE DEL PRODUCTOR -->
                                    <div style="font-size: 12px; color: var(--cafe-grisaceo); margin-bottom: 10px;">
                                        👨‍🌾 Vendedor: <strong><?php echo !empty($producto['productor_nombre']) ? htmlspecialchars($producto['productor_nombre']) : 'Legado'; ?></strong>
                                    </div>

                                    <!-- Botón para ir al detalle del producto -->
                                    <a href="detalle.php?id=<?php echo $producto['id']; ?>" class="btn btn-primario btn-bloque" style="text-decoration:none;">Ver / Comprar</a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="grid-column: 1 / -1; text-align: center; color: var(--cafe-grisaceo);">No hay productos registrados en este momento.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>