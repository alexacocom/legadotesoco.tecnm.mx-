<?php
require 'auth.php';
requiere_rol(['cliente', 'admin', 'superadmin']);

$id_usuario = $_SESSION['id_usuario'];
$id_contacto = isset($_GET['contacto']) ? intval($_GET['contacto']) : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enviar_mensaje'])) {
    $receptor_id = intval($_POST['receptor_id']);
    $texto_mensaje = trim($_POST['mensaje']);

    if (!empty($texto_mensaje) && $receptor_id > 0) {
        $stmt = $conexion->prepare("INSERT INTO mensajes (emisor_id, receptor_id, mensaje) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $id_usuario, $receptor_id, $texto_mensaje);
        $stmt->execute();
        $stmt->close();
        header("Location: mensaje_cliente.php?contacto=" . $receptor_id);
        exit();
    }
}

// Traer a TODOS los productores
$contactos = $conexion->query("SELECT id, nombre FROM usuarios WHERE rol = 'productor' ORDER BY nombre ASC");

$nombre_contacto = "Selecciona un contacto";
if ($id_contacto > 0) {
    $stmt_nombre = $conexion->prepare("SELECT nombre FROM usuarios WHERE id = ?");
    $stmt_nombre->bind_param("i", $id_contacto);
    $stmt_nombre->execute();
    $res_nombre = $stmt_nombre->get_result()->fetch_assoc();
    if ($res_nombre) $nombre_contacto = $res_nombre['nombre'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Mensajes</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .chat-container { display: flex; height: 70vh; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .chat-sidebar { width: 30%; background: #f0f2f5; border-right: 1px solid #ddd; overflow-y: auto; }
        .chat-contacto { padding: 15px; border-bottom: 1px solid #ddd; cursor: pointer; display: flex; align-items: center; gap: 10px; }
        .chat-contacto:hover { background: #e9ecef; }
        .chat-contacto.activo { background: #e6f4ea; border-left: 4px solid var(--verde-principal); }
        .chat-contacto img { width: 40px; height: 40px; border-radius: 50%; }
        .chat-area { width: 70%; display: flex; flex-direction: column; background: #efeae2; }
        .chat-header { padding: 15px; background: var(--verde-oscuro); color: white; font-weight: bold; }
        .chat-historial { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; }
        .mensaje-burbuja { max-width: 70%; padding: 10px 15px; border-radius: 15px; font-size: 14px; line-height: 1.4; position: relative; }
        .mensaje-enviado { background: #d9fdd3; align-self: flex-end; border-bottom-right-radius: 2px; color: #000; }
        .mensaje-recibido { background: #fff; align-self: flex-start; border-bottom-left-radius: 2px; color: #000; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
        .chat-input-area { padding: 15px; background: #f0f2f5; display: flex; gap: 10px; }
        .chat-input-area input { flex: 1; padding: 12px; border: none; border-radius: 20px; outline: none; }
        .btn-enviar { background: var(--verde-principal); color: white; border: none; padding: 10px 20px; border-radius: 20px; cursor: pointer; font-weight: bold; }
        .nombre-emisor { font-size: 11px; font-weight: bold; color: var(--verde-oscuro); display: block; margin-bottom: 4px; }
    </style>
</head>
<body>
    <div class="contenedor-app">
        <aside class="sidebar">
            <div class="logo">🌿 <span>Legado</span></div>
            <nav>
                <ul>
                    <li><a href="index.php">🏠 Inicio</a></li>
                    <li><a href="productos.php">📦 Productos</a></li>
                    <li><a href="mis_pedidos.php">🛒 Mis pedidos</a></li>
                    <li><a href="carrito.php">🛍️ Carrito</a></li>
                    <li><a href="favoritos.php">❤️ Favoritos</a></li>
                    <li><a href="mensaje_cliente.php" class="activo">💬 Mensajes</a></li>
                    <li><a href="perfil.php">👤 Mi perfil</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="cerrar-sesion" style="text-decoration:none;">🚪 Cerrar sesión</a>
        </aside>

        <main class="contenido-principal">
            <div class="barra-superior"><h1>💬 Mensajes</h1></div>

            <div class="chat-container">
                <div class="chat-sidebar">
                    <?php while($contacto = $contactos->fetch_assoc()): ?>
                        <a href="mensaje_cliente.php?contacto=<?= $contacto['id'] ?>" style="text-decoration:none; color:inherit;">
                            <div class="chat-contacto <?= ($id_contacto === intval($contacto['id'])) ? 'activo' : '' ?>">
                                <img src="https://i.pravatar.cc/40?u=<?= $contacto['id'] ?>" alt="Avatar">
                                <div><strong><?= htmlspecialchars($contacto['nombre']) ?></strong><br><small style="color:gray;">Productor</small></div>
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>

                <div class="chat-area">
                    <div class="chat-header"><?= htmlspecialchars($nombre_contacto) ?></div>
                    
                    <!-- El historial ahora se carga mediante JavaScript -->
                    <div class="chat-historial" id="historial">
                        <p style="text-align:center; color:gray; margin-top:20px;">Cargando mensajes...</p>
                    </div>

                    <?php if ($id_contacto > 0): ?>
                        <form method="POST" class="chat-input-area">
                            <input type="hidden" name="receptor_id" value="<?= $id_contacto ?>">
                            <input type="text" name="mensaje" placeholder="Escribe un mensaje..." required autocomplete="off">
                            <button type="submit" name="enviar_mensaje" class="btn-enviar">Enviar</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    
    <!-- SCRIPT DE TIEMPO REAL -->
    <script>
        const historial = document.getElementById('historial');
        const idContacto = <?= $id_contacto ?>;
        
        function cargarMensajes() {
            if (idContacto > 0) {
                fetch('obtener_mensajes.php?contacto=' + idContacto)
                    .then(response => response.text())
                    .then(data => {
                        // Solo actualiza si el contenido ha cambiado para evitar parpadeos
                        if (historial.innerHTML !== data) {
                            historial.innerHTML = data;
                            historial.scrollTop = historial.scrollHeight; // Baja al último mensaje
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        }

        // Llama a la función cada 2 segundos
        if (idContacto > 0) {
            setInterval(cargarMensajes, 2000);
            cargarMensajes(); // Carga inicial
        }
    </script>
</body>
</html>