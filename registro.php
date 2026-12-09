<?php
session_start();
require 'conexion.php';

$error = "";
$exito = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']); // Recibimos el teléfono
    $password = $_POST['password'];
    $confirmar = $_POST['confirmar'];

    if ($password !== $confirmar) {
        $error = "Las contraseñas no coinciden.";
    } else {
        // Verificar si el correo ya existe
        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Este correo ya está registrado.";
        } else {
            // Encriptar contraseña y guardar (ahora con el campo telefono)
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt_insert = $conexion->prepare("INSERT INTO usuarios (nombre, correo, telefono, password, rol) VALUES (?, ?, ?, ?, 'cliente')");
            $stmt_insert->bind_param("ssss", $nombre, $correo, $telefono, $hash);
            
            if ($stmt_insert->execute()) {
                $exito = "¡Registro exitoso! Ya puedes iniciar sesión.";
            } else {
                $error = "Error al registrar: " . $conexion->error;
            }
            $stmt_insert->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legado - Registro de Clientes</title>
    <!-- Corregí la ruta del CSS para que cargue bien -->
    <link rel="stylesheet" href="estilos.css">
    <style>
        /* Fondo con la imagen y capa oscura igual que en el login */
        body { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh;
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('img/fondo.JPEG');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 0;
        }
        
        .login-container { 
            background: rgba(255, 255, 255, 0.95); 
            padding: 40px; 
            border-radius: var(--borde-redondeado); 
            box-shadow: 0 10px 25px rgba(0,0,0,0.3); 
            width: 100%; 
            max-width: 450px; 
            text-align: center; 
            backdrop-filter: blur(5px);
        }
        
        .login-container .logo { font-size: 32px; font-weight: 700; color: var(--verde-oscuro); margin-bottom: 10px; }
        .login-container .logo span { color: var(--verde-principal); }
        .login-container h2 { font-size: 18px; color: var(--cafe-grisaceo); margin-bottom: 25px; font-weight: 500; }
        
        .form-group { margin-bottom: 15px; text-align: left; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--verde-oscuro); margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; outline: none; transition: border 0.3s; box-sizing: border-box; }
        .form-group input:focus { border-color: var(--verde-principal); }
        
        .error-msg { background: #ffe6e6; color: #cc0000; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 15px; }
        .exito-msg { background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 15px; }
        .link-login { font-size: 13px; margin-top: 15px; display: block; color: var(--verde-principal); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">🌿 <span>Legado</span></div>
        <h2>Crea tu cuenta de Cliente</h2>

        <?php if ($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($exito): ?>
            <div class="exito-msg"><?php echo $exito; ?></div>
        <?php endif; ?>

        <form method="POST" action="registro.php">
            <div class="form-group">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej. Juan Pérez" required>
            </div>
            <div class="form-group">
                <label for="correo">Correo Electrónico</label>
                <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
            </div>
            <!-- NUEVO CAMPO DE TELÉFONO -->
            <div class="form-group">
                <label for="telefono">Número de Teléfono</label>
                <input type="tel" id="telefono" name="telefono" placeholder="Ej. 9851234567" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="********" required>
            </div>
            <div class="form-group">
                <label for="confirmar">Confirmar Contraseña</label>
                <input type="password" id="confirmar" name="confirmar" placeholder="********" required>
            </div>
            <button type="submit" class="btn btn-primario btn-bloque" style="padding: 12px; font-size: 15px;">Registrarse</button>
        </form>
        
        <a href="login.php" class="link-login">¿Ya tienes cuenta? Inicia sesión</a>
    </div>
</body>
</html>