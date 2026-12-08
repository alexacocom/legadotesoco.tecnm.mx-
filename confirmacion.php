<?php
session_start();
require_once 'conexion.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }

$titulo = "¡Encuesta completada!";
$menu = '
<a href="dashboard.php"><span class="icon">📋</span> Mi encuesta</a>
<a href="perfil.php"><span class="icon">👤</span> Mi perfil</a>
';
include 'header.php';
?>

<div class="card text-center" style="padding:50px 30px;">
    <div class="check-circle">✓</div>
    <h2 style="font-size:1.8rem;">¡Encuesta completada!</h2>
    <p class="text-muted mt-2">Gracias por compartir tu experiencia. Tus respuestas han sido registradas correctamente.</p>

    <div class="grid grid-2 mt-3" style="text-align:left;">
        <div style="background:#EFF6FF; padding:20px; border-radius:10px;">
            <strong>📋 Herramientas evaluadas</strong>
            <p class="text-muted mt-1">ChatGPT, Claude, Gemini, Copilot</p>
        </div>
        <div style="background:#F0FDF4; padding:20px; border-radius:10px;">
            <strong>⏱ Tiempo estimado</strong>
            <p class="text-muted mt-1">Encuesta completada en su totalidad</p>
        </div>
    </div>

    <div class="mt-3">
        <a href="dashboard.php" class="btn btn-primary" style="width:auto; padding:14px 40px;">Volver al inicio</a>
    </div>
</div>

<?php include 'footer.php'; ?>