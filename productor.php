<?php
// Incluimos el archivo de seguridad para verificar la sesión y el rol
require 'auth.php';

// Verificamos que el usuario sea productor (o admin/superadmin por si acaso)
requiere_rol(['productor', 'admin', 'superadmin']);

$id_user = $_SESSION['id_usuario'];
$rol = $_SESSION['rol'];
$nombre = $_SESSION['usuario'];

// Contamos cuántos productos tiene este productor (si es admin, cuenta todos)
if ($rol === 'productor') {
    $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM productos WHERE productor_id = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $total_productos = $stmt->get_result()->fetch_assoc()['total'];
} else {
    $total_productos = $conexion->query("SELECT COUNT(*) AS total FROM productos")->fetch_assoc()['total'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Mi Panel de Productor</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-app">
        <!-- SIDEBAR (Menú lateral) -->
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="productor.php" class="activo">🌱 Mi Panel</a></li>
                    <li><a href="productor_productos.php">📦 Mis Productos</a></li>
                    <li><a href="productor_pedidos.php">🛒 Pedidos Recibidos</a></li>
                    <li><a href="perfil.php">👤 Mi Perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="contenido-principal">
            <div class="barra-superior">
                <h1>Panel de Productor</h1>
                <div class="perfil-usuario">
                    <span><?php echo htmlspecialchars($nombre); ?></span>
                    <img src="https://i.pravatar.cc/40?img=8" alt="Perfil">
                </div>
            </div>

            <!-- Banner de Bienvenida -->
            <div class="tarjeta" style="background: var(--verde-oscuro); color: white; margin-bottom: 20px;">
                <h2>¡Hola, <?php echo htmlspecialchars($nombre); ?>!</h2>
                <p style="opacity: 0.9;">Bienvenido a tu espacio de trabajo. Desde aquí puedes gestionar tus productos locales y ver los pedidos que has recibido.</p>
            </div>

            <!-- Estadísticas del Productor -->
            <div class="grid-estadisticas">
                <div class="estadistica-card">
                    <div class="icono">📦</div>
                    <div class="info">
                        <h3><?php echo $total_productos; ?></h3>
                        <p>Productos publicados</p>
                    </div>
                </div>
                <div class="estadistica-card">
                    <div class="icono">🛒</div>
                    <div class="info">
                        <h3>0</h3> <!-- Aquí podrías hacer otra consulta para contar pedidos -->
                        <p>Pedidos pendientes</p>
                    </div>
                </div>
            </div>

            <div class="tarjeta">
                <h3>Acciones rápidas</h3>
                <div style="display:flex; gap:10px; margin-top:15px;">
                    <a href="productor_productos.php" class="btn btn-primario" style="text-decoration:none;">📦 Gestionar mis productos</a>
                    <a href="productor_pedidos.php" class="btn btn-secundario" style="text-decoration:none;">🛒 Ver pedidos recibidos</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>