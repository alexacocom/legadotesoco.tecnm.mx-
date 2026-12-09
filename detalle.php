<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }

if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$id_prod = intval($_GET['id']);

// Consulta con JOIN para traer la categoría y el nombre del productor
$stmt = $conexion->prepare("
    SELECT p.*, c.nombre AS categoria, u.nombre AS productor_nombre 
    FROM productos p 
    JOIN categorias c ON p.categoria_id = c.id 
    LEFT JOIN usuarios u ON p.productor_id = u.id 
    WHERE p.id = ?
");
$stmt->bind_param("i", $id_prod);
$stmt->execute();
$prod = $stmt->get_result()->fetch_assoc();

if (!$prod) { header("Location: index.php"); exit(); }

// Lógica para agregar al carrito
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cantidad'])) {
    $cantidad = intval($_POST['cantidad']);
    if ($cantidad > 0) {
        // Si ya está en el carrito, sumamos la cantidad
        if (isset($_SESSION['carrito'][$id_prod])) {
            $_SESSION['carrito'][$id_prod] += $cantidad;
        } else {
            $_SESSION['carrito'][$id_prod] = $cantidad;
        }
        header("Location: carrito.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - <?php echo htmlspecialchars($prod['nombre']); ?></title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-app">
        <!-- SIDEBAR ACTUALIZADO -->
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="index.php">🏠 Inicio</a></li>
                    <li><a href="productos.php">📦 Productos</a></li>
                    <li><a href="mis_pedidos.php">🛒 Mis pedidos</a></li>
                    <li><a href="carrito.php">🛍️ Carrito</a></li>
                    <li><a href="favoritos.php">❤️ Favoritos</a></li>
                    <li><a href="mensaje_cliente.php">💬 Mensajes</a></li>
                    <li><a href="perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior">
                <a href="productos.php" style="text-decoration:none; color:var(--verde-principal); font-weight:600;">← Volver a productos</a>
            </div>

            <div class="tarjeta" style="display:flex; gap:30px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 300px;">
                    <img src="<?php echo !empty($prod['imagen']) ? htmlspecialchars($prod['imagen']) : 'https://via.placeholder.com/400'; ?>" style="width:100%; border-radius:10px; object-fit:cover; max-height:400px;">
                </div>
                
                <div style="flex: 1; min-width: 300px; display:flex; flex-direction:column; justify-content:center;">
                    <span style="background:var(--verde-claro); color:var(--verde-oscuro); padding:4px 10px; border-radius:20px; font-size:12px; font-weight:bold; width:fit-content; margin-bottom:10px;">
                        <?php echo htmlspecialchars($prod['categoria']); ?>
                    </span>
                    
                    <h2 style="color:var(--verde-oscuro); font-size:28px;"><?php echo htmlspecialchars($prod['nombre']); ?></h2>
                    
                    <!-- NOMBRE DEL PRODUCTOR -->
                    <p style="font-size: 14px; color: var(--cafe-grisaceo); margin: 5px 0 15px 0;">
                        👨‍🌾 Vendedor: <strong style="color: var(--verde-oscuro);"><?php echo !empty($prod['productor_nombre']) ? htmlspecialchars($prod['productor_nombre']) : 'Legado'; ?></strong>
                    </p>

                    <h3 style="color:var(--verde-principal); font-size:24px; margin:0 0 10px 0;">$<?php echo number_format($prod['precio'],2); ?>/kg</h3>
                    <p style="color:var(--cafe-grisaceo); line-height:1.6; margin-bottom:20px;"><?php echo nl2br(htmlspecialchars($prod['descripcion'])); ?></p>
                    
                    <form method="POST" style="display:flex; gap:10px;">
                        <input type="number" name="cantidad" value="1" min="1" max="<?php echo $prod['stock']; ?>" style="width:80px; padding:10px; border-radius:8px; border:1px solid #ddd; text-align:center;">
                        <button type="submit" class="btn btn-primario" style="flex:1;">Agregar al carrito</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>