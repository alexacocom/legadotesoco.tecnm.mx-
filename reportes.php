<?php
session_start();
require_once 'conexion.php';
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php"); exit;
}

$fecha_desde = $_GET['desde'] ?? date('Y-m-01');
$fecha_hasta = $_GET['hasta'] ?? date('Y-m-d');

$sql = "SELECT u.matricula, u.nombre, u.semestre, u.genero, e.fecha_fin
        FROM encuestas e
        JOIN usuarios u ON u.id = e.usuario_id
        WHERE e.estado='completada'
        AND DATE(e.fecha_fin) BETWEEN '$fecha_desde' AND '$fecha_hasta'
        ORDER BY e.fecha_fin DESC";
$res = $conexion->query($sql);

$porSem = $conexion->query("
    SELECT u.semestre, COUNT(*) c FROM encuestas e
    JOIN usuarios u ON u.id=e.usuario_id
    WHERE e.estado='completada' GROUP BY u.semestre ORDER BY u.semestre
");
$labelsSem = []; $dataSem = [];
while ($r = $porSem->fetch_assoc()) {
    $labelsSem[] = $r['semestre'] . '°';
    $dataSem[] = $r['c'];
}

$titulo = "Reportes";
$subtitulo = "Análisis estadístico";
$menu = '
<a href="admin.php"><span class="icon">📊</span> Resultados</a>
<a href="reportes.php" class="active"><span class="icon">📈</span> Reportes</a>
';
include 'header.php';
?>

<div class="card">
    <h3 class="card-title">Filtros</h3>
    <form method="GET" class="grid grid-3">
        <div class="form-group">
            <label>Desde</label>
            <input type="date" name="desde" value="<?= $fecha_desde ?>">
        </div>
        <div class="form-group">
            <label>Hasta</label>
            <input type="date" name="hasta" value="<?= $fecha_hasta ?>">
        </div>
        <div class="form-group" style="display:flex; align-items:flex-end;">
            <button class="btn btn-primary" style="width:100%;">Aplicar filtro</button>
        </div>
    </form>
</div>

<div class="card">
    <h3 class="card-title">Participación por semestre</h3>
    <canvas id="chartSem" height="100"></canvas>
</div>

<div class="card">
    <h3 class="card-title">Detalle de respuestas (<?= $res->num_rows ?>)</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Matrícula</th><th>Nombre</th><th>Semestre</th><th>Género</th><th>Fecha</th></tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['matricula']) ?></td>
                        <td><?= htmlspecialchars($r['nombre']) ?></td>
                        <td><?= $r['semestre'] ?>°</td>
                        <td><?= htmlspecialchars($r['genero']) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['fecha_fin'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
new Chart(document.getElementById('chartSem'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labelsSem) ?>,
        datasets: [{
            label: 'Encuestas completadas',
            data: <?= json_encode($dataSem) ?>,
            borderColor: '#1A56DB',
            backgroundColor: 'rgba(26,86,219,.1)',
            tension: .4,
            fill: true
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});
</script>

<?php include 'footer.php'; ?>