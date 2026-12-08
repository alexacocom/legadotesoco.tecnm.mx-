<?php
require 'auth.php';
// Permite tanto a admin como a superadmin
requiere_rol(['admin', 'superadmin']);

$tablas = [];
$res = $conexion->query("SHOW TABLES");
while ($row = $res->fetch_array()) {
    $tablas[] = $row[0];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Estructura BD Admin</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor-app">
    <aside class="sidebar">
        <div class="logo">🌿 <span>Legado</span></div>
        <nav>
            <ul>
                <li><a href="admin.php">🏠 Inicio</a></li>
                <li><a href="admin_productos.php">📦 Productos</a></li>
                <li><a href="admin_pedidos.php">🛒 Pedidos</a></li>
                <li><a href="admin_usuarios.php">👥 Usuarios</a></li>
                <li><a href="admin_reportes.php">📊 Reportes</a></li>
                <li><a href="admin_estructura.php" class="activo">🏗️ Estructura BD</a></li>
                <li><a href="admin_perfil.php">👤 Mi perfil</a></li>
            </ul>
        </nav>
        <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
    </aside>

    <main class="contenido-principal">
        <div class="barra-superior"><h1>🏗️ Estructura de la Base de Datos (Admin)</h1></div>
        
        <?php foreach ($tablas as $tabla): ?>
            <div class="tarjeta" style="margin-bottom: 20px;">
                <h3 style="color: var(--verde-principal); margin-bottom: 10px;">Tabla: <?= $tabla ?></h3>
                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr><th>Columna</th><th>Tipo</th><th>Nulo</th><th>Llave</th><th>Extra</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $columnas = $conexion->query("DESCRIBE $tabla");
                            while ($col = $columnas->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><strong><?= $col['Field'] ?></strong></td>
                                    <td><?= $col['Type'] ?></td>
                                    <td><?= $col['Null'] ?></td>
                                    <td><?= $col['Key'] ?></td>
                                    <td><?= $col['Extra'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    </main>
</div>
</body>
</html>