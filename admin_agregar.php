<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$mensaje = "";
$error = "";

$cat_resultado = $conexion->query("SELECT id, nombre FROM categorias");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $categoria_id = intval($_POST['categoria_id']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $descripcion = trim($_POST['descripcion']);
    
    $ruta_imagen = "";

    // Lógica para subir la imagen al servidor
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = $_FILES['imagen']['name'];
        $tipo_archivo = $_FILES['imagen']['type'];
        $tmp_archivo = $_FILES['imagen']['tmp_name'];
        
        $tipos_permitidos = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        
        if (in_array($tipo_archivo, $tipos_permitidos)) {
            $extension = pathinfo($nombre_archivo, PATHINFO_EXTENSION);
            $nuevo_nombre = uniqid('prod_') . '.' . $extension;
            $ruta_destino = 'img/' . $nuevo_nombre;
            
            // Crear carpeta si no existe
            if (!file_exists('img')) { mkdir('img', 0777, true); }

            if (move_uploaded_file($tmp_archivo, $ruta_destino)) {
                $ruta_imagen = $ruta_destino;
            } else {
                $error = "Error al mover la imagen a la carpeta.";
            }
        } else {
            $error = "Formato no válido. Solo JPG, PNG o WEBP.";
        }
    } elseif (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
        $error = "Error al subir la imagen. Código: " . $_FILES['imagen']['error'];
    }

    if (empty($nombre) || $categoria_id <= 0 || $precio <= 0) {
        $error = "Llena los campos obligatorios.";
    } elseif (empty($error)) {
        // Esto va dentro del archivo admin_agregar.php, donde dice $stmt = $conexion->prepare("INSERT...
$productor_id = ($_SESSION['rol'] === 'productor') ? $_SESSION['id_usuario'] : NULL;

$stmt = $conexion->prepare("INSERT INTO productos (categoria_id, productor_id, nombre, descripcion, precio, stock, imagen) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iissdis", $categoria_id, $productor_id, $nombre, $descripcion, $precio, $stock, $imagen);

        if ($stmt->execute()) {
            $mensaje = "¡Producto agregado con éxito!";
            $_POST = array(); 
        } else {
            $error = "Error al guardar: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Agregar Producto</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-app">
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="admin.php">🏠 Inicio</a></li>
                    <li><a href="admin_productos.php" class="activo">📦 Productos</a></li>
                    <li><a href="admin_pedidos.php">🛒 Pedidos</a></li>
                    <li><a href="admin_usuarios.php">👥 Usuarios</a></li>
                    <li><a href="admin_reportes.php">📊 Reportes</a></li>
                    <li><a href="admin_perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior">
                <h1>Agregar Producto</h1>
                <a href="admin_productos.php" class="btn btn-secundario" style="text-decoration:none;">← Volver</a>
            </div>

            <div class="tarjeta" style="max-width: 600px;">
                <?php if ($mensaje): ?><div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?php echo $mensaje; ?></div><?php endif; ?>
                <?php if ($error): ?><div style="background: #ffe6e6; color: #cc0000; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?php echo $error; ?></div><?php endif; ?>

                <form method="POST" action="admin_agregar.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nombre del producto *</label>
                        <input type="text" name="nombre" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Categoría *</label>
                        <select name="categoria_id" required>
                            <option value="">Selecciona una categoría</option>
                            <?php while($cat = $cat_resultado->fetch_assoc()): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nombre']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Precio *</label>
                        <input type="number" step="0.01" name="precio" required>
                    </div>

                    <div class="form-group">
                        <label>Stock (Cantidad)</label>
                        <input type="number" name="stock" value="0">
                    </div>

                    <div class="form-group">
                        <label>Imagen del Producto</label>
                        <input type="file" name="imagen" accept="image/*">
                        <small style="color: var(--cafe-grisaceo); font-size: 11px;">Formatos permitidos: JPG, PNG, WEBP.</small>
                    </div>

                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea name="descripcion"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primario" style="padding: 12px 20px; font-size: 15px; width: 100%;">Guardar Producto</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>