<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}
$nombre = $_SESSION['nombre'] ?? 'Estudiante';
$iniciales = strtoupper(substr($nombre, 0, 1));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'IA Insight' ?> - ITSVA</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="logo">IA</div>
            <div>
                <strong>IA Insight</strong>
                <small>ITSVA</small>
            </div>
        </div>
        <?= $menu ?? '' ?>
        <div style="margin-top:auto; padding-top:20px; border-top:1px solid #E2E8F0;">
            <a href="cerrar_sesion.php"><span class="icon">🚪</span> Cerrar sesión</a>
        </div>
    </aside>
    <main class="main">
        <div class="topbar">
            <div>
                <h1><?= $titulo ?? '' ?></h1>
                <?php if (!empty($subtitulo)): ?>
                    <div class="greeting"><?= $subtitulo ?></div>
                <?php endif; ?>
            </div>
            <div class="user-chip">
                <div class="avatar"><?= $iniciales ?></div>
                <span>Hola, <?= htmlspecialchars(explode(' ', $nombre)[0]) ?></span>
            </div>
        </div>