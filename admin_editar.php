<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') { header("Location: login.php"); exit(); }

$id = intval($_GET['id']);
$mensaje = "";
$error = "";

$prod = $conexion->query("SELECT * FROM productos WHERE id = $id")->fetch_assoc();
if (!$prod) { header("Location: admin_productos.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $categoria_id = intval($_POST['categoria_id']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $descripcion = trim($_POST['descripcion']);
    
    $ruta_imagen = $prod['imagen'];

    // Si se sube una nueva imagen, reemplazamos la vieja
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = $_FILES['imagen']['name'];
        $tipo_archivo = $_FILES['imagen']['type'];
        $tmp_archivo = $_FILES['imagen']['tmp_name'];
        $tipos_permitidos = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];

        if (in_array($tipo_archivo, $tipos_permitidos)) {
            $extension = pathinfo($nombre_archivo, PATHINFO_EXTENSION);
            $nuevo_nombre = uniqid('prod_') . '.' . $extension;
            $ruta_destino = 'img/' . $nuevo_nombre;
            
            if (!file_exists('img')) { mkdir('img', 0777, true); }

            if (move_uploaded_file($tmp_archivo, $ruta_destino)) {
                // Borramos la imagen anterior si existía y estaba en la carpeta img
                if (!empty($prod['imagen']) && file_exists($prod['imagen']) && strpos($prod['imagen'], 'img/') === 0) {
                    unlink($prod['imagen']);
                }
                $ruta_imagen = $ruta_destino;
            } else {
                $error = "Error al subir la nueva imagen.";
            }
        } else {
            $error = "Formato no válido. Solo JPG, PNG o WEBP.";
        }
    }

    if (empty($error)) {
        $stmt = $conexion->prepare("UPDATE productos SET categoria_id=?, nombre=?, descripcion=?, precio=?, stock=?, imagen=? WHERE id=?");
        $stmt->bind_param("issdisi", $categoria_id, $nombre, $descripcion, $precio, $stock, $ruta_imagen, $id);
        
        if ($stmt->execute()) {
            $mensaje = "¡Producto actualizado con éxito!";
            $prod = $conexion->query("SELECT * FROM productos WHERE id = $id")->fetch_assoc();
        } else {
            $error = "Error al actualizar: " . $stmt->error;
        }
    }
}

$cat_resultado = $conexion->query("SELECT id, nombre FROM categorias");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Editar Producto</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .img-actual { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; margin-top: 10px; border: 1px solid #ddd; }
    </style>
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
                <h1>Editar Producto</h1>
                <a href="admin_productos.php" class="btn btn-secundario" style="text-decoration:none;">← Volver</a>
            </div>

            <div class="tarjeta" style="max-width: 600px;">
                <?php if ($mensaje): ?><div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?php echo $mensaje; ?></div><?php endif; ?>
                <?php if ($error): ?><div style="background: #ffe6e6; color: #cc0000; padding: 10px; border-radius: 8px; margin-bottom: 15px;"><?php echo $error; ?></div><?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($prod['nombre']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Categoría</label>
                        <select name="categoria_id" required>
                            <?php while($cat = $cat_resultado->fetch_assoc()): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php if($cat['id'] == $prod['categoria_id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($cat['nombre']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Precio</label>
                        <input type="number" step="0.01" name="precio" value="<?php echo $prod['precio']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" value="<?php echo $prod['stock']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Cambiar Imagen (Opcional)</label>
                        <input type="file" name="imagen" accept="image/*">
                        <p style="font-size:12px; color:var(--cafe-grisaceo); margin-top:10px;">Imagen actual:</p>
                        <?php if(!empty($prod['imagen'])): ?>
                            <img src="<?php echo htmlspecialchars($prod['imagen']); ?>" class="img-actual">
                        <?php else: ?>
                            <p style="font-size:12px; color:#cc0000;">Sin imagen registrada</p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea name="descripcion"><?php echo htmlspecialchars($prod['descripcion']); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primario" style="width:100%; padding:12px;">Guardar Cambios</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>