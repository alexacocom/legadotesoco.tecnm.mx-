<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Legado - Acceso Denegado</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background: var(--crema); margin: 0; }
        .error-container { background: white; padding: 40px; border-radius: var(--borde-redondeado); text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.1); max-width: 400px; }
        h1 { color: #cc0000; margin-bottom: 10px; }
        p { color: var(--cafe-grisaceo); margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="error-container">
        <div style="font-size: 50px; margin-bottom: 10px;">🚫</div>
        <h1>Acceso Denegado</h1>
        <p>No tienes los permisos necesarios para ver esta página. Si crees que es un error, contacta al administrador.</p>
        <a href="login.php" class="btn btn-primario" style="text-decoration:none;">Volver al inicio</a>
    </div>
</body>
</html>