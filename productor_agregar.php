<?php
require 'auth.php';
requiere_rol(['productor', 'admin', 'superadmin']);

$mensaje = "";
$error = "";

$cat_resultado = $conexion->query("SELECT id, nombre FROM categorias");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $categoria_id = intval($_POST['categoria_id']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $descripcion = trim($_POST['descripcion']);
    $productor_id = $_SESSION['id_usuario'];
    
    // Lógica para subir la imagen local
    $ruta_imagen = ""; 
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = $_FILES['imagen']['name'];
        $tipo_archivo = $_FILES['imagen']['type'];
        $tmp_archivo = $_FILES['imagen']['tmp_name'];
        
        // Validar que sea una imagen
        if (strpos($tipo_archivo, "image") !== false) {
            // Generar un nombre único para que no se sobreescriban las fotos
            $extension = pathinfo($nombre_archivo, PATHINFO_EXTENSION);
            $nuevo_nombre = uniqid('prod_') . '.' . $extension;
            
            // Mover el archivo a la carpeta img_productos
            $carpeta_destino = "img_productos/" . $nuevo_nombre;
            
            if (move_uploaded_file($tmp_archivo, $carpeta_destino)) {
                $ruta_imagen = $carpeta_destino;
            } else {
                $error = "Error al subir la imagen al servidor.";
            }
        } else {
            $error = "El archivo seleccionado no es una imagen válida.";
        }
    }

    if (empty($nombre) || $categoria_id <= 0 || $precio <= 0) {
        $error = "Por favor, llena los campos obligatorios (Nombre, Categoría y Precio).";
    } else {
        $stmt = $conexion->prepare("INSERT INTO productos (categoria_id, productor_id, nombre, descripcion, precio, stock, imagen) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissdis", $categoria_id, $productor_id, $nombre, $descripcion, $precio, $stock, $ruta_imagen);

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
    <style>
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 14px; color: var(--verde-oscuro); }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; font-size: 14px; box-sizing: border-box; }
        .form-group textarea { resize: vertical; height: 100px; }
    </style>
</head>
<body>
    <div class="contenedor-app">
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="productor.php">🌱 Mi Panel</a></li>
                    <li><a href="productor_productos.php" class="activo">📦 Mis Productos</a></li>
                    <li><a href="productor_pedidos.php">🛒 Pedidos Recibidos</a></li>
                    <li><a href="perfil.php">👤 Mi Perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior">
                <h1>Agregar Nuevo Producto</h1>
                <a href="productor_productos.php" class="btn btn-secundario" style="text-decoration:none;">← Volver a mis productos</a>
            </div>

            <div class="tarjeta" style="max-width: 600px;">
                <?php if ($mensaje): ?>
                    <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?php echo $mensaje; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div style="background: #ffe6e6; color: #cc0000; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- OJO AQUÍ: enctype="multipart/form-data" es obligatorio para subir archivos -->
                <form method="POST" action="productor_agregar.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nombre del producto *</label>
                        <input type="text" name="nombre" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Categoría *</label>
                        <select name="categoria_id" required>
                            <option value="">Selecciona una categoría</option>
                            <?php while($cat = $cat_resultado->fetch_assoc()): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['nombre']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Precio *</label>
                        <input type="number" step="0.01" name="precio" required>
                    </div>

                    <div class="form-group">
                        <label>Stock (Cantidad disponible)</label>
                        <input type="number" name="stock" value="0">
                    </div>

                    <!-- CAMBIO AQUÍ: Ahora es un input de tipo file -->
                    <div class="form-group">
                        <label>Foto del Producto (JPG o PNG)</label>
                        <input type="file" name="imagen" accept="image/*">
                    </div>

                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea name="descripcion"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primario" style="padding: 12px 20px; font-size: 15px;">Guardar Producto</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>