<?php
session_start();
require 'conexion.php';
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: login.php"); exit(); }

$mensaje = "";
$error = "";

// 1. Dar de alta un cliente
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_usuario'])) {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Validar que el correo no exista
    $check = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $check->bind_param("s", $correo);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $error = "Ese correo ya está registrado.";
    } else {
        $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, correo, telefono, password, rol) VALUES (?, ?, ?, ?, 'cliente')");
        $stmt->bind_param("ssss", $nombre, $correo, $telefono, $password);
        if ($stmt->execute()) { 
            $mensaje = "¡Cliente registrado con éxito!"; 
        } else { 
            $error = "Error al registrar: " . $conexion->error; 
        }
    }
}

// 2. Eliminar un cliente
if (isset($_GET['eliminar'])) {
    $id_eliminar = intval($_GET['eliminar']);
    $conexion->query("DELETE FROM usuarios WHERE id = $id_eliminar AND rol = 'cliente'");
    header("Location: admin_usuarios.php");
    exit();
}

// 3. Buscar clientes (opcional, pero útil si hay muchos)
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$sql = "SELECT * FROM usuarios WHERE rol = 'cliente'";
if ($busqueda !== '') {
    $sql .= " AND (nombre LIKE '%$busqueda%' OR correo LIKE '%$busqueda%')";
}
$sql .= " ORDER BY id DESC";
$usuarios = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Tabla de Clientes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-app">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="admin.php">🏠 Inicio</a></li>
                    <li><a href="admin_productos.php">📦 Productos</a></li>
                    <li><a href="admin_pedidos.php">🛒 Pedidos</a></li>
                    <li><a href="admin_usuarios.php" class="activo">👥 Usuarios</a></li>
                    <li><a href="admin_reportes.php">📊 Reportes</a></li>
                    <li><a href="admin_perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior">
                <h1>Tabla de Clientes</h1>
                <div class="perfil-usuario">
                    <span>Administrador</span>
                    <img src="https://i.pravatar.cc/40?img=12" alt="Admin">
                </div>
            </div>

            <!-- Formulario de Alta de Clientes -->
            <div class="tarjeta">
                <h3>Dar de alta nuevo cliente</h3>
                <?php if($mensaje): ?><div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?php echo $mensaje; ?></div><?php endif; ?>
                <?php if($error): ?><div style="background: #ffe6e6; color: #cc0000; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?php echo $error; ?></div><?php endif; ?>
                
                <form method="POST" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">
                    <input type="text" name="nombre" placeholder="Nombre completo" required style="padding:10px; border-radius:8px; border:1px solid #ddd; flex:1; min-width:200px;">
                    <input type="email" name="correo" placeholder="Correo electrónico" required style="padding:10px; border-radius:8px; border:1px solid #ddd; flex:1; min-width:200px;">
                    <input type="text" name="telefono" placeholder="Número de contacto (ej. 9851234567)" required style="padding:10px; border-radius:8px; border:1px solid #ddd; flex:1; min-width:200px;">
                    <input type="password" name="password" placeholder="Contraseña" required style="padding:10px; border-radius:8px; border:1px solid #ddd; flex:1; min-width:150px;">
                    <button type="submit" name="agregar_usuario" class="btn btn-primario" style="padding:10px 20px;">Registrar</button>
                </form>
            </div>

            <!-- Tabla de Clientes -->
            <div class="tarjeta">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                    <h3>Lista de clientes registrados</h3>
                    <!-- Buscador -->
                    <form method="GET" style="display:flex; gap:5px;">
                        <input type="text" name="buscar" placeholder="Buscar cliente..." value="<?php echo htmlspecialchars($busqueda); ?>" style="padding:8px; border-radius:8px; border:1px solid #ddd;">
                        <button type="submit" class="btn btn-secundario" style="padding:8px 15px;">🔍</button>
                    </form>
                </div>

                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Fecha de Registro</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($usuarios->num_rows > 0): ?>
                                <?php while($u = $usuarios->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $u['id']; ?></td>
                                        <td style="font-weight:600; color:var(--verde-oscuro);"><?php echo htmlspecialchars($u['nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($u['correo']); ?></td>
                                        <td>
                                            <?php if(!empty($u['telefono'])): ?>
                                                <a href="https://wa.me/52<?php echo htmlspecialchars($u['telefono']); ?>" target="_blank" style="color:var(--verde-principal); text-decoration:none;">
                                                    📱 <?php echo htmlspecialchars($u['telefono']); ?>
                                                </a>
                                            <?php else: ?>
                                                <span style="color:#aaa;">Sin registrar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($u['fecha_registro'])); ?></td>
                                        <td>
                                            <a href="admin_usuarios.php?eliminar=<?php echo $u['id']; ?>" onclick="return confirm('¿Estás seguro de eliminar a este cliente?')" title="Eliminar" style="text-decoration:none; font-size:18px;">🗑️</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; padding:20px;">No se encontraron clientes registrados.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>