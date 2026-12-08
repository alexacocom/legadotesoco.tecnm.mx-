<?php
require 'auth.php';
requiere_rol(['superadmin']);
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Super Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor-app">
    <aside class="sidebar">
        <div class="logo">🌿 <span>Legado</span></div>
        <nav>
            <ul>
                <li><a href="superadmin.php" class="activo">🛡️ Panel Super</a></li>
                <li><a href="admin.php">🏠 Admin Plataforma</a></li>
                <li><a href="admin_productos.php">📦 Productos</a></li>
                <li><a href="admin_pedidos.php">🛒 Pedidos</a></li>
                <li><a href="admin_usuarios.php">👥 Usuarios</a></li>
                <li><a href="superadmin_roles.php">🔑 Gestionar Roles</a></li>
                <li><a href="superadmin_sql.php">🗄️ Consola SQL</a></li>
                <li><a href="superadmin_estructura.php">🏗️ Estructura BD</a></li>
            </ul>
        </nav>
        <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
    </aside>

    <main class="contenido-principal">
        <div class="barra-superior">
            <h1>🛡️ Panel de Super Usuario</h1>
            <div class="perfil-usuario">
                <span><?= htmlspecialchars($usuario) ?></span>
                <img src="https://i.pravatar.cc/40?img=68" alt="Super">
            </div>
        </div>

        <div class="tarjeta" style="background: var(--verde-oscuro); color:white;">
            <h2>Control Absoluto del Sistema</h2>
            <p style="opacity:.85;">Desde aquí puedes gestionar todos los módulos, usuarios y la estructura de la base de datos.</p>
        </div>

        <div class="grid-estadisticas">
            <?php
            $roles = $conexion->query("SELECT rol, COUNT(*) AS total FROM usuarios GROUP BY rol");
            while ($r = $roles->fetch_assoc()):
            ?>
                <div class="estadistica-card">
                    <div class="icono">👤</div>
                    <div class="info">
                        <h3><?= $r['total'] ?></h3>
                        <p><?= ucfirst($r['rol']) ?>s</p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="tarjeta">
            <h3>Acciones rápidas</h3>
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:15px;">
                <a href="superadmin_roles.php" class="btn btn-primario" style="text-decoration:none;">Gestionar Roles</a>
                <a href="superadmin_sql.php" class="btn btn-primario" style="text-decoration:none;">Consola SQL</a>
                <a href="superadmin_estructura.php" class="btn btn-primario" style="text-decoration:none;">Ver Estructura BD</a>
            </div>
        </div>
    </main>
</div>
</body>
</html>