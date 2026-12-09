<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }

$total_pagar = 0;
$productos_carrito = [];

// Si el usuario confirma la compra (Pasa a la base de datos)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['finalizar_compra'])) {
    if (!empty($_SESSION['carrito'])) {
        $id_usuario = $_SESSION['id_usuario'];
        
        // 1. Crear el pedido principal
        $stmt_pedido = $conexion->prepare("INSERT INTO pedidos (usuario_id, total, estado) VALUES (?, 0, 'Pendiente')");
        $stmt_pedido->bind_param("i", $id_usuario);
        $stmt_pedido->execute();
        $pedido_id = $conexion->insert_id;
        
        $total_real = 0;

        // 2. Guardar el detalle y actualizar el stock
        foreach ($_SESSION['carrito'] as $id_prod => $cant) {
            $prod = $conexion->query("SELECT precio, stock FROM productos WHERE id = $id_prod")->fetch_assoc();
            $subtotal = $prod['precio'] * $cant;
            $total_real += $subtotal;
            
            // Insertar detalle
            $stmt_detalle = $conexion->prepare("INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
            $stmt_detalle->bind_param("iiid", $pedido_id, $id_prod, $cant, $prod['precio']);
            $stmt_detalle->execute();
            
            // Restar stock
            $nuevo_stock = $prod['stock'] - $cant;
            $conexion->query("UPDATE productos SET stock = $nuevo_stock WHERE id = $id_prod");
        }
        
        // Actualizar el total real del pedido
        $conexion->query("UPDATE pedidos SET total = $total_real WHERE id = $pedido_id");
        
        // Vaciar carrito y mandar a "Mis pedidos"
        unset($_SESSION['carrito']);
        header("Location: mis_pedidos.php");
        exit();
    }
}

// Calcular totales para mostrar en pantalla
if (!empty($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $id => $cant) {
        $prod = $conexion->query("SELECT nombre, precio, imagen FROM productos WHERE id = $id")->fetch_assoc();
        if ($prod) {
            $prod['cantidad'] = $cant;
            $prod['subtotal'] = $prod['precio'] * $cant;
            $productos_carrito[] = $prod;
            $total_pagar += $prod['subtotal'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Carrito</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-app">
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="index.php" class="activo">🏠 Inicio</a></li>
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
            <div class="barra-superior"><h1>Carrito de compras</h1></div>

            <div class="tarjeta">
                <?php if (empty($productos_carrito)): ?>
                    <p style="text-align:center; padding:20px;">Tu carrito está vacío. <a href="index.php" style="color:var(--verde-principal);">Ir a comprar</a></p>
                <?php else: ?>
                    <table style="width:100%; margin-bottom:20px;">
                        <?php foreach($productos_carrito as $item): ?>
                            <tr style="border-bottom:1px solid #eee;">
                                <td style="padding:10px; width:60px;"><img src="<?php echo $item['imagen']; ?>" style="width:50px; height:50px; border-radius:8px; object-fit:cover;"></td>
                                <td style="padding:10px;"><?php echo $item['nombre']; ?></td>
                                <td style="padding:10px;"><?php echo $item['cantidad']; ?></td>
                                <td style="padding:10px;">$<?php echo number_format($item['precio'],2); ?></td>
                                <td style="padding:10px; font-weight:bold;">$<?php echo number_format($item['subtotal'],2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>

                    <div style="text-align:right; margin-bottom:20px;">
                        <h3>Total a pagar: <span style="color:var(--verde-principal);">$<?php echo number_format($total_pagar, 2); ?></span></h3>
                    </div>

                    <form method="POST">
                        <button type="submit" name="finalizar_compra" class="btn btn-primario btn-bloque" style="padding:15px; font-size:16px;">Finalizar compra</button>
                    </form>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>