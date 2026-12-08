<?php
session_start();
require_once 'conexion.php';
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'estudiante') {
    header("Location: index.php"); exit;
}

$uid = $_SESSION['usuario_id'];
$q = $conexion->query("SELECT * FROM encuestas WHERE usuario_id = $uid ORDER BY id DESC LIMIT 1");
$enc = $q->fetch_assoc();

$estado = $enc['estado'] ?? 'pendiente';
$paso   = $enc['paso_actual'] ?? 1;
$pct    = $estado === 'completada' ? 100 : (($paso-1)/4)*100;

$titulo = "Mi encuesta";
$subtitulo = "Panel del estudiante";
$menu = '
<a href="dashboard.php" class="active"><span class="icon">📋</span> Mi encuesta</a>
<a href="perfil.php"><span class="icon">👤</span> Mi perfil</a>
';
include 'header.php';
?>

<div class="card">
    <h2 style="font-size:1.5rem;">¡Hola, <?= htmlspecialchars(explode(' ', $_SESSION['nombre'])[0]) ?>! 👋</h2>
    <p class="text-muted mt-1">Gracias por participar en esta encuesta. Tu opinión es muy valiosa.</p>
    <div class="mt-3">
        <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:.9rem;">
            <span>Progreso de la encuesta</span>
            <strong><?= $pct ?>%</strong>
        </div>
        <div class="progress"><div class="fill" style="width:<?= $pct ?>%"></div></div>
    </div>
</div>

<div class="grid grid-2">
    <div class="stat-card">
        <div class="icon">📝</div>
        <h3><?= $estado === 'completada' ? 'Completada' : 'Pendiente' ?></h3>
        <p><?= $estado === 'completada' ? 'Gracias por tu participación.' : 'Aún no has completado la encuesta.' ?></p>
    </div>
    <div class="stat-card">
        <div class="icon">👤</div>
        <h3>Mi perfil</h3>
        <p>Revisa y actualiza tu información personal.</p>
    </div>
</div>

<div class="text-center mt-3">
    <?php if ($estado === 'completada'): ?>
        <a href="confirmacion.php" class="btn btn-success" style="padding:14px 40px;">Ver mis resultados →</a>
    <?php else: ?>
        <a href="encuesta.php?paso=<?= $paso ?>" class="btn btn-primary" style="padding:14px 40px; width:auto;">
            <?= $paso > 1 ? 'Continuar encuesta' : 'Comenzar encuesta' ?> →
        </a>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>