<?php
session_start();
require_once 'conexion.php';
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'estudiante') {
    header("Location: index.php"); exit;
}

$uid = $_SESSION['usuario_id'];
$paso = intval($_GET['paso'] ?? 1);
if ($paso < 1) $paso = 1;
if ($paso > 4) $paso = 4;

$enc = $conexion->query("SELECT * FROM encuestas WHERE usuario_id = $uid ORDER BY id DESC LIMIT 1")->fetch_assoc();
if (!$enc) {
    $conexion->query("INSERT INTO encuestas (usuario_id) VALUES ($uid)");
    $enc = $conexion->query("SELECT * FROM encuestas WHERE usuario_id = $uid ORDER BY id DESC LIMIT 1")->fetch_assoc();
}
$eid = $enc['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $clave => $valor) {
        if (strpos($clave, 'p_') === 0) {
            $claveEsc = $conexion->real_escape_string($clave);
            $conexion->query("DELETE FROM respuestas WHERE encuesta_id = $eid AND pregunta_clave = '$claveEsc'");
            $stmt = $conexion->prepare("INSERT INTO respuestas (encuesta_id, pregunta_clave, respuesta) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $eid, $clave, $valor);
            $stmt->execute();
        }
    }

    if ($paso < 4) {
        $next = $paso + 1;
        $conexion->query("UPDATE encuestas SET paso_actual = $next WHERE id = $eid");
        header("Location: encuesta.php?paso=$next");
        exit;
    } else {
        $conexion->query("UPDATE encuestas SET estado='completada', paso_actual=4, fecha_fin=NOW() WHERE id = $eid");
        header("Location: confirmacion.php");
        exit;
    }
}

$titulo = "Encuesta de Uso de Herramientas de IA";
$subtitulo = "Paso $paso de 4";
$menu = '
<a href="dashboard.php"><span class="icon">📋</span> Mi encuesta</a>
<a href="perfil.php"><span class="icon">👤</span> Mi perfil</a>
';
include 'header.php';
?>

<div class="steps">
    <div class="step <?= $paso==1?'active':($paso>1?'done':'') ?>">1. Herramientas</div>
    <div class="step <?= $paso==2?'active':($paso>2?'done':'') ?>">2. Conocimiento</div>
    <div class="step <?= $paso==3?'active':($paso>3?'done':'') ?>">3. Frecuencia</div>
    <div class="step <?= $paso==4?'active':'' ?>">4. Percepción</div>
</div>

<form method="POST">
<?php if ($paso === 1): ?>
    <div class="card">
        <h3 class="card-title">1. Herramientas de IA que utilizas</h3>
        <p class="text-muted mb-3">Selecciona las herramientas que usas y para cada una indica tu nivel de conocimiento, horas por semana y si la usas para propósitos académicos.</p>

        <?php
        $herramientas = [
            'chatgpt' => 'ChatGPT',
            'claude'  => 'Claude',
            'gemini'  => 'Gemini',
            'copilot' => 'GitHub Copilot'
        ];
        foreach ($herramientas as $key => $nombre): ?>
            <div style="border:1px solid #E2E8F0; border-radius:10px; padding:16px; margin-bottom:12px;">
                <label style="display:flex; align-items:center; gap:10px; font-weight:600; cursor:pointer;">
                    <input type="checkbox" name="p_usa_<?= $key ?>" value="si" style="width:auto;">
                    <?= $nombre ?>
                </label>
                <div class="grid grid-3 mt-2">
                    <select name="p_conocimiento_<?= $key ?>" style="padding:8px;border-radius:6px;border:1px solid #E2E8F0;">
                        <option value="">Nivel de conocimiento</option>
                        <option>Básico</option>
                        <option>Intermedio</option>
                        <option>Avanzado</option>
                    </select>
                    <select name="p_horas_<?= $key ?>" style="padding:8px;border-radius:6px;border:1px solid #E2E8F0;">
                        <option value="">Horas por semana</option>
                        <option>0-1</option>
                        <option>1-5</option>
                        <option>5-10</option>
                        <option>+10</option>
                    </select>
                    <label style="display:flex;align-items:center;gap:6px;font-size:.85rem;">
                        <input type="checkbox" name="p_academico_<?= $key ?>" value="si" style="width:auto;">
                        ¿La usas para propósitos académicos?
                    </label>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php elseif ($paso === 2): ?>
    <div class="card">
        <h3 class="card-title">2. Nivel de conocimiento general</h3>
        <p class="text-muted mb-3">¿Cómo calificas tu nivel general de conocimiento en herramientas de IA?</p>

        <label class="radio-card"><input type="radio" name="p_nivel" value="1" required><div class="radio-content">1 - Nulo</div></label>
        <label class="radio-card"><input type="radio" name="p_nivel" value="2"><div class="radio-content">2 - Básico</div></label>
        <label class="radio-card"><input type="radio" name="p_nivel" value="3"><div class="radio-content">3 - Intermedio</div></label>
        <label class="radio-card"><input type="radio" name="p_nivel" value="4"><div class="radio-content">4 - Avanzado</div></label>
        <label class="radio-card"><input type="radio" name="p_nivel" value="5"><div class="radio-content">5 - Experto</div></label>
    </div>

<?php elseif ($paso === 3): ?>
    <div class="card">
        <h3 class="card-title">3. Frecuencia de uso</h3>
        <p class="text-muted mb-3">¿Con qué frecuencia utilizas herramientas de IA en tus actividades académicas?</p>

        <label class="radio-card"><input type="radio" name="p_frecuencia" value="nunca" required><div class="radio-content">Nunca</div></label>
        <label class="radio-card"><input type="radio" name="p_frecuencia" value="ocasional"><div class="radio-content">Ocasionalmente (1-2 veces al mes)</div></label>
        <label class="radio-card"><input type="radio" name="p_frecuencia" value="semanal"><div class="radio-content">Semanalmente</div></label>
        <label class="radio-card"><input type="radio" name="p_frecuencia" value="diario"><div class="radio-content">Diariamente</div></label>
    </div>

<?php elseif ($paso === 4): ?>
    <div class="card">
        <h3 class="card-title">4. Percepción y ética</h3>
        <p class="text-muted mb-3">Comparte tu opinión sobre el uso responsable de la IA.</p>

        <div class="form-group">
            <label>¿Consideras que la IA puede mejorar tu aprendizaje? *</label>
            <select name="p_mejora" required>
                <option value="">Selecciona</option>
                <option>Totalmente de acuerdo</option>
                <option>De acuerdo</option>
                <option>Neutral</option>
                <option>En desacuerdo</option>
            </select>
        </div>

        <div class="form-group">
            <label>¿Conoces los riesgos éticos del uso de IA en la educación? *</label>
            <select name="p_riesgos" required>
                <option value="">Selecciona</option>
                <option>Sí, los conozco bien</option>
                <option>Algunos</option>
                <option>No los conozco</option>
            </select>
        </div>

        <div class="form-group">
            <label>Comentarios adicionales (opcional)</label>
            <textarea name="p_comentarios" rows="4"></textarea>
        </div>
    </div>
<?php endif; ?>

    <div style="display:flex; justify-content:space-between; gap:12px; margin-top:20px;">
        <?php if ($paso > 1): ?>
            <a href="encuesta.php?paso=<?= $paso-1 ?>" class="btn btn-outline">← Anterior</a>
        <?php else: ?>
            <a href="dashboard.php" class="btn btn-outline">← Cancelar</a>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary" style="width:auto;">
            <?= $paso < 4 ? 'Siguiente →' : 'Finalizar encuesta ✓' ?>
        </button>
    </div>
</form>

<?php include 'footer.php'; ?>