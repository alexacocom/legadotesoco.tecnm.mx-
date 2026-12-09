<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }

$id_usuario = $_SESSION['id_usuario'];
$rol = $_SESSION['rol'];

// Consultamos los datos del usuario actual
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
        <!-- SIDEBAR INTELIGENTE (CAMBIA SEGÚN EL ROL) -->
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <?php if ($rol === 'cliente'): ?>
                        <!-- MENÚ PARA CLIENTE -->
                        <li><a href="index.php">🏠 Inicio</a></li>
                        <li><a href="productos.php">📦 Productos</a></li>
                        <li><a href="mis_pedidos.php">🛒 Mis pedidos</a></li>
                        <li><a href="carrito.php">🛍️ Carrito</a></li>
                        <li><a href="favoritos.php">❤️ Favoritos</a></li>
                        <li><a href="mensaje_cliente.php">💬 Mensajes</a></li>
                        <li><a href="perfil.php" class="activo">👤 Mi perfil</a></li>

                    <?php elseif ($rol === 'productor'): ?>
                        <!-- MENÚ PARA PRODUCTOR -->
                        <li><a href="productor.php">🌱 Mi Panel</a></li>
                        <li><a href="productor_productos.php">📦 Mis Productos</a></li>
                        <li><a href="productor_pedidos.php">🛒 Pedidos Recibidos</a></li>
<li><a href="productor_reportes.php">📊 Mis Reportes</a></li>
                        <li><a href="mensaje_productor.php">💬 Mensajes</a></li>
                        <li><a href="perfil.php" class="activo">👤 Mi Perfil</a></li>

                    <?php elseif ($rol === 'admin' || $rol === 'superadmin'): ?>
                        <!-- MENÚ PARA ADMINISTRADOR / SUPERADMIN -->
                        <li><a href="<?= ($rol === 'superadmin') ? 'superadmin.php' : 'admin.php' ?>">🏠 Panel Principal</a></li>
                        <li><a href="admin_productos.php">📦 Productos</a></li>
                        <li><a href="admin_pedidos.php">🛒 Pedidos</a></li>
                        <li><a href="admin_usuarios.php">👥 Usuarios</a></li>
                        <li><a href="admin_reportes.php">📊 Reportes</a></li>
                        <li><a href="perfil.php" class="activo">👤 Mi Perfil</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="contenido-principal">
            <div class="barra-superior"><h1>Mi Perfil</h1></div>

            <div class="tarjeta" style="max-width: 500px; margin: 0 auto; text-align: center;">
                <img src="https://i.pravatar.cc/150?img=5" style="width:100px; height:100px; border-radius:50%; margin-bottom:15px; object-fit:cover;">
                
                <h2 style="color:var(--verde-oscuro);"><?php echo htmlspecialchars($user['nombre']); ?></h2>
                <p style="color:var(--cafe-grisaceo); margin-bottom:10px;"><?php echo htmlspecialchars($user['correo']); ?></p>
                
                <!-- Mostramos una etiqueta con el rol del usuario -->
                <span style="background:var(--verde-claro); color:var(--verde-oscuro); padding:5px 15px; border-radius:20px; font-size:12px; font-weight:bold; display:inline-block; margin-bottom:20px;">
                    Rol: <?php echo ucfirst($rol); ?>
                </span>
                
                <div style="text-align:left; background:var(--crema); padding:15px; border-radius:10px; margin-bottom:20px;">
                    <p style="margin-bottom:10px;"><strong>Teléfono:</strong> <?php echo !empty($user['telefono']) ? htmlspecialchars($user['telefono']) : 'No registrado'; ?></p>
                    <p><strong>Dirección:</strong> <?php echo !empty($user['direccion']) ? htmlspecialchars($user['direccion']) : 'No registrada'; ?></p>
                </div>

                <button class="btn btn-secundario btn-bloque">Editar Información</button>
            </div>
        </main>
    </div>
</body>
</html>