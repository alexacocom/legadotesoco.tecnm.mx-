<?php
require 'auth.php';
requiere_rol(['superadmin']);

// Obtener todas las tablas de la base de datos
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
    <title>Legado - Estructura BD</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor-app">
    <aside class="sidebar">
        <div class="logo">🌿 <span>Legado</span></div>
        <nav>
            <ul>
                <li><a href="superadmin.php">🛡️ Panel Super</a></li>
                <li><a href="superadmin_roles.php">🔑 Gestionar Roles</a></li>
                <li><a href="superadmin_sql.php">🗄️ Consola SQL</a></li>
                <li><a href="superadmin_estructura.php" class="activo">🏗️ Estructura BD</a></li>
            </ul>
        </nav>
        <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
    </aside>

    <main class="contenido-principal">
        <div class="barra-superior"><h1>🏗️ Estructura de la Base de Datos</h1></div>
        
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