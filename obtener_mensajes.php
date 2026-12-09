<?php
require 'auth.php';

$id_usuario = $_SESSION['id_usuario'];
$id_contacto = isset($_GET['contacto']) ? intval($_GET['contacto']) : 0;

if ($id_contacto > 0) {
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

    if ($mensajes->num_rows > 0) {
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
        <?php 
        endwhile;
    } else {
        echo '<p style="text-align:center; color:gray; margin-top:20px;">Aún no hay mensajes. ¡Envía el primero!</p>';
    }
}
?>