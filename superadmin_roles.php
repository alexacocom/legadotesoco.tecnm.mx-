<?php
require 'auth.php';
requiere_rol(['superadmin']);

// Cambiar rol si se envía el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_rol'])) {
    $id  = intval($_POST['id_usuario']);
    $nuevo_rol = $_POST['nuevo_rol'];
    $roles_validos = ['superadmin','admin','productor','cliente'];
    if (in_array($nuevo_rol, $roles_validos)) {
        $stmt = $conexion->prepare("UPDATE usuarios SET rol = ? WHERE id = ?");
        $stmt->bind_param("si", $nuevo_rol, $id);
        $stmt->execute();
    }
}

// Eliminar usuario (solo superadmin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_usuario'])) {
    $id = intval($_POST['id_eliminar']);
    if ($id !== $_SESSION['id_usuario']) { // No se puede eliminar a sí mismo
        $conexion->query("DELETE FROM usuarios WHERE id = $id");
    }
}

$usuarios = $conexion->query("SELECT id, nombre, correo, rol FROM usuarios ORDER BY rol, nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Gestión de Roles</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor-app">
    <aside class="sidebar">
        <div class="logo">🌿 <span>Legado</span></div>
        <nav>
            <ul>
                <li><a href="superadmin.php">🛡️ Panel Super</a></li>
                <li><a href="superadmin_roles.php" class="activo">🔑 Gestionar Roles</a></li>
                <li><a href="superadmin_sql.php">🗄️ Consola SQL</a></li>
                <li><a href="superadmin_estructura.php">🏗️ Estructura BD</a></li>
            </ul>
        </nav>
        <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
    </aside>

    <main class="contenido-principal">
        <div class="barra-superior"><h1>🔑 Gestión de Roles y Usuarios</h1></div>

        <div class="tarjeta">
            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Nombre</th><th>Correo</th><th>Rol actual</th><th>Cambiar rol</th><th>Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($u = $usuarios->fetch_assoc()): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= htmlspecialchars($u['nombre']) ?></td>
                            <td><?= htmlspecialchars($u['correo']) ?></td>
                            <td><span class="etiqueta"><?= $u['rol'] ?></span></td>
                            <td>
                                <form method="POST" style="display:flex; gap:5px;">
                                    <input type="hidden" name="id_usuario" value="<?= $u['id'] ?>">
                                    <select name="nuevo_rol">
                                        <?php foreach (['superadmin','admin','productor','cliente'] as $r): ?>
                                            <option value="<?= $r ?>" <?= $u['rol']===$r?'selected':'' ?>><?= $r ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="cambiar_rol" class="btn btn-secundario">OK</button>
                                </form>
                            </td>
                            <td>
                                <?php if ($u['id'] != $_SESSION['id_usuario']): ?>
                                <form method="POST" onsubmit="return confirm('¿Eliminar este usuario?');">
                                    <input type="hidden" name="id_eliminar" value="<?= $u['id'] ?>">
                                    <button type="submit" name="eliminar_usuario" style="background:none;border:none;cursor:pointer;font-size:18px;">🗑️</button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>