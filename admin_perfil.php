<?php
session_start();
require 'conexion.php';

// Seguridad: Solo el admin puede entrar
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') { 
    header("Location: login.php"); 
    exit(); 
}

$mensaje = "";
$error = "";

// Como el admin está hardcodeado (no tiene ID en la BD), lo buscamos por su correo
$correo_admin = 'admin@legado.com'; 
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo_admin);
$stmt->execute();
$resultado = $stmt->get_result();
$admin_data = $resultado->fetch_assoc();

// Si el admin no existe en la BD, lo creamos automáticamente
if (!$admin_data) {
    $pass_default = password_hash('admin123', PASSWORD_DEFAULT);
    $conexion->query("INSERT INTO usuarios (nombre, correo, password, rol, telefono) VALUES ('Administrador', '$correo_admin', '$pass_default', 'admin', '9999999999')");
    // Volvemos a buscar
    $stmt->execute();
    $resultado = $stmt->get_result();
    $admin_data = $resultado->fetch_assoc();
}

// Lógica para actualizar la foto
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar_foto'])) {
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tipo_archivo = $_FILES['foto']['type'];
        $tipos_permitidos = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];

        if (in_array($tipo_archivo, $tipos_permitidos)) {
            $datos_binarios = file_get_contents($_FILES['foto']['tmp_name']);
            $foto_base64 = 'data:' . $tipo_archivo . ';base64,' . base64_encode($datos_binarios);

            $update = $conexion->prepare("UPDATE usuarios SET foto_perfil = ? WHERE id = ?");
            $update->bind_param("si", $foto_base64, $admin_data['id']);
            
            if ($update->execute()) {
                $mensaje = "¡Foto de perfil actualizada con éxito!";
                // Refrescamos los datos
                $stmt->execute();
                $resultado = $stmt->get_result();
                $admin_data = $resultado->fetch_assoc();
            } else {
                $error = "Error al guardar la foto en la base de datos.";
            }
        } else {
            $error = "El archivo debe ser una imagen (JPG, PNG o WEBP).";
        }
    } else {
        $error = "Por favor, selecciona una imagen.";
    }
}

// Determinamos qué foto mostrar (la de la BD o una por defecto)
$foto_mostrar = !empty($admin_data['foto_perfil']) ? $admin_data['foto_perfil'] : 'https://i.pravatar.cc/150?img=12';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Mi Perfil Admin</title>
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
                    <li><a href="admin_usuarios.php">👥 Usuarios</a></li>
                    <li><a href="admin_reportes.php">📊 Reportes</a></li>
                    <li><a href="admin_perfil.php" class="activo">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior"><h1>Mi Perfil (Administrador)</h1></div>
            
            <div class="tarjeta" style="max-width: 450px; margin: 0 auto; text-align: center;">
                
                <?php if ($mensaje): ?>
                    <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?php echo $mensaje; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div style="background: #ffe6e6; color: #cc0000; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- Foto de perfil actual -->
                <img src="<?php echo $foto_mostrar; ?>" style="width:120px; height:120px; border-radius:50%; margin-bottom:15px; object-fit:cover; border: 3px solid var(--verde-claro);">
                
                <h2 style="color:var(--verde-oscuro); margin-bottom:5px;">Administrador</h2>
                <p style="color:var(--cafe-grisaceo); margin-bottom:15px;"><?php echo htmlspecialchars($admin_data['correo']); ?></p>
                
                <span style="background:var(--verde-claro); color:var(--verde-oscuro); padding:5px 15px; border-radius:20px; font-size:12px; font-weight:bold; display:inline-block; margin-bottom:25px;">Rol: Admin</span>

                <!-- Formulario para cambiar la foto -->
                <hr style="border:0; border-top:1px solid #eee; margin-bottom:20px;">
                <h3 style="font-size:16px; color:var(--verde-oscuro); margin-bottom:15px;">Cambiar Foto de Perfil</h3>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group" style="text-align:left;">
                        <input type="file" name="foto" accept="image/*" required>
                    </div>
                    <button type="submit" name="actualizar_foto" class="btn btn-primario" style="width:100%; padding:10px;">Subir Nueva Foto</button>
                </form>

            </div>
        </main>
    </div>
</body>
</html>