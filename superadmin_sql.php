<?php
require 'auth.php';
requiere_rol(['superadmin']);

$resultado = null;
$error = '';
$consulta = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['sql'])) {
    $consulta = $_POST['sql'];
    try {
        $res = $conexion->query($consulta);
        if ($res === false) {
            $error = $conexion->error;
        } else {
            $resultado = $res;
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Consola SQL</title>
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
                <li><a href="superadmin_sql.php" class="activo">🗄️ Consola SQL</a></li>
                <li><a href="superadmin_estructura.php">🏗️ Estructura BD</a></li>
            </ul>
        </nav>
        <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
    </aside>

    <main class="contenido-principal">
        <div class="barra-superior"><h1>🗄️ Consola SQL (Super Usuario)</h1></div>

        <div class="tarjeta">
            <form method="POST">
                <textarea name="sql" rows="5" style="width:100%; padding:10px; border-radius:8px; font-family:monospace; font-size:13px;" placeholder="Escribe tu consulta SQL aquí..."><?= htmlspecialchars($consulta) ?></textarea>
                <button type="submit" class="btn btn-primario" style="margin-top:10px;">Ejecutar</button>
            </form>
        </div>

        <?php if ($error): ?>
            <div class="tarjeta" style="background:#ffe6e6; color:#cc0000; margin-top:15px;">
                <strong>Error:</strong> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($resultado && $resultado instanceof mysqli_result): ?>
            <div class="tarjeta" style="margin-top:15px;">
                <div class="tabla-responsive">
                    <table>
                        <thead><tr>
                            <?php while ($campo = $resultado->fetch_field()): ?>
                                <th><?= htmlspecialchars($campo->name) ?></th>
                            <?php endwhile; ?>
                        </tr></thead>
                        <tbody>
                        <?php while ($fila = $resultado->fetch_assoc()): ?>
                            <tr>
                                <?php foreach ($fila as $valor): ?>
                                    <td><?= htmlspecialchars((string)$valor) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php elseif ($resultado === true): ?>
            <div class="tarjeta" style="background:#d4edda; color:#155724; margin-top:15px;">Consulta ejecutada correctamente.</div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>