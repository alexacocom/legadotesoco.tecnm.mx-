<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Favoritos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-app">
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="index.php">🏠 Inicio</a></li>
                    <li><a href="productos.php">📦 Productos</a></li>
                    <li><a href="mis_pedidos.php">🛒 Mis pedidos</a></li>
                    <li><a href="carrito.php">🛍️ Carrito</a></li>
                    <li><a href="favoritos.php" class="activo">❤️ Favoritos</a></li>
                    <li><a href="mensaje_cliente.php">💬 Mensajes</a></li>
                    <li><a href="perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>
        <main class="contenido-principal">
            <div class="barra-superior"><h1>Mis Favoritos</h1></div>
            <div class="tarjeta" style="text-align:center; padding: 50px;">
                <h2 style="color:var(--cafe-grisaceo); margin-bottom:10px;">Próximamente</h2>
                <p>Aquí podrás guardar los productos que más te gusten.</p>
            </div>
        </main>
    </div>
</body>
</html>