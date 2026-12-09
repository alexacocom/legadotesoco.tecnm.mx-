<?php
require 'auth.php';
requiere_rol(['cliente', 'admin', 'superadmin']);

$id_usuario = $_SESSION['id_usuario'];
$id_contacto = isset($_GET['contacto']) ? intval($_GET['contacto']) : 0;

// Lógica para enviar el mensaje
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enviar_mensaje'])) {
    $receptor_id = intval($_POST['receptor_id']);
    $texto_mensaje = trim($_POST['mensaje']);

    if (!empty($texto_mensaje) && $receptor_id > 0) {
        $stmt = $conexion->prepare("INSERT INTO mensajes (emisor_id, receptor_id, mensaje) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $id_usuario, $receptor_id, $texto_mensaje);
        $stmt->execute();
        $stmt->close();
        
        // Recargar para ver el mensaje enviado
        header("Location: mensaje_cliente.php?contacto=" . $receptor_id);
        exit();
    }
}

// CONSULTA MEJORADA: Trae a todos los productores y ordena arriba a los que tienen mensajes recientes
$sql_contactos = "
    SELECT u.id, u.nombre, MAX(m.fecha_envio) AS ultimo_mensaje
    FROM usuarios u
    LEFT JOIN mensajes m ON (m.emisor_id = u.id AND m.receptor_id = $id_usuario) 
                         OR (m.receptor_id = u.id AND m.emisor_id = $id_usuario)
    WHERE u.rol = 'productor'
    GROUP BY u.id, u.nombre
    ORDER BY ultimo_mensaje DESC, u.nombre ASC
";
$contactos = $conexion->query($sql_contactos);

// Obtener el nombre del contacto seleccionado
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
        
        /* ESTILO PARA EL NOMBRE DEL EMISOR */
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
                <!-- LISTA DE CONTACTOS -->
                <div class="chat-sidebar">
                    <?php if($contactos->num_rows > 0): ?>
                        <?php while($contacto = $contactos->fetch_assoc()): ?>
                            <a href="mensaje_cliente.php?contacto=<?= $contacto['id'] ?>" style="text-decoration:none; color:inherit;">
                                <div class="chat-contacto <?= ($id_contacto === intval($contacto['id'])) ? 'activo' : '' ?>">
                                    <img src="https://i.pravatar.cc/40?u=<?= $contacto['id'] ?>" alt="Avatar">
                                    <div>
                                        <strong><?= htmlspecialchars($contacto['nombre']) ?></strong><br>
                                        <small style="color:gray;">Productor</small>
                                        <?php if($contacto['ultimo_mensaje']): ?>
                                            <br><small style="color:var(--verde-principal); font-size:10px;">Tiene mensajes</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="padding:15px; text-align:center; color:gray;">No hay productores registrados.</p>
                    <?php endif; ?>
                </div>

                <!-- ÁREA DEL CHAT -->
                <div class="chat-area">
                    <div class="chat-header"><?= htmlspecialchars($nombre_contacto) ?></div>
                    
                    <div class="chat-historial" id="historial">
                        <?php if ($id_contacto > 0): ?>
                            <?php
                            // Consulta que trae el historial e incluye el nombre de quien envía
                            $stmt_msgs = $conexion->prepare("
                                SELECT m.*, u.nombre AS nombre_emisor 
                                FROM mensajes m 
                                JOIN usuarios u ON m.emisor_id = u.id
                                WHERE (m.emisor_id = ? AND m.receptor_id = ?) 
                                   OR (m.emisor_id = ? AND m.receptor_id = ?) 
                                ORDER BY m.fecha_envio ASC
                            ");
                            $stmt_msgs->bind_param("iiii", $id_usuario, $id_contacto, $id_contacto, $id_usuario);
                            $stmt_msgs->execute();
                            $mensajes = $stmt_msgs->get_result();

                            if ($mensajes->num_rows > 0):
                                while($msg = $mensajes->fetch_assoc()):
                                    $es_mio = ($msg['emisor_id'] == $id_usuario);
                                ?>
                                    <div class="mensaje-burbuja <?= $es_mio ? 'mensaje-enviado' : 'mensaje-recibido' ?>">
                                        <span class="nombre-emisor"><?= htmlspecialchars($msg['nombre_emisor']) ?></span>
                                        <?= nl2br(htmlspecialchars($msg['mensaje'])) ?>
                                        <div style="font-size: 10px; color: gray; text-align: right; margin-top: 5px;">
                                            <?= date('H:i', strtotime($msg['fecha_envio'])) ?>
                                        </div>
                                    </div>
                                <?php endwhile; 
                            else: ?>
                                <p style="text-align:center; color:gray; margin-top:20px;">Aún no hay mensajes. ¡Envía el primero!</p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p style="text-align:center; color:gray; margin-top:20px;">Selecciona un productor de la lista para comenzar a chatear.</p>
                        <?php endif; ?>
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
    
    <!-- Script para hacer scroll automático al último mensaje -->
    <script>
        const historial = document.getElementById('historial');
        if (historial) {
            historial.scrollTop = historial.scrollHeight;
        }
    </script>
</body>
</html>