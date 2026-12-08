<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }

$id_usuario = $_SESSION['id_usuario'];
$user = $conexion->query("SELECT * FROM usuarios WHERE id = $id_usuario")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Mi Perfil</title>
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
                    <li><a href="favoritos.php">❤️ Favoritos</a></li>
                    <li><a href="chat.php">💬 Chat</a></li>
                    <li><a href="perfil.php" class="activo">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior"><h1>Mi Perfil</h1></div>

            <div class="tarjeta" style="max-width: 500px; margin: 0 auto; text-align: center;">
                <img src="https://i.pravatar.cc/150?img=5" style="width:100px; height:100px; border-radius:50%; margin-bottom:15px; object-fit:cover;">
                <h2 style="color:var(--verde-oscuro);"><?php echo htmlspecialchars($user['nombre']); ?></h2>
                <p style="color:var(--cafe-grisaceo); margin-bottom:20px;"><?php echo htmlspecialchars($user['correo']); ?></p>
                
                <div style="text-align:left; background:var(--crema); padding:15px; border-radius:10px; margin-bottom:20px;">
                    <p style="margin-bottom:10px;"><strong>Teléfono:</strong> <?php echo !empty($user['telefono']) ? $user['telefono'] : 'No registrado'; ?></p>
                    <p><strong>Dirección:</strong> <?php echo !empty($user['direccion']) ? $user['direccion'] : 'No registrada'; ?></p>
                </div>

                <button class="btn btn-secundario btn-bloque">Editar Información</button>
            </div>
        </main>
    </div>
</body>
</html>