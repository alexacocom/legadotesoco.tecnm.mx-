<?php
session_start();
require 'conexion.php';

// Si ya hay una sesión iniciada, redirigir según el rol
if (isset($_SESSION['usuario'])) {
    switch ($_SESSION['rol']) {
        case 'superadmin': header("Location: superadmin.php"); break;
        case 'admin':      header("Location: admin.php"); break;
        case 'productor':  header("Location: productor.php"); break;
        default:           header("Location: index.php"); break;
    }
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']); // Aquí se recibe el correo
    $password = $_POST['password'];

    // Buscamos al usuario en la base de datos por su correo
    $stmt = $conexion->prepare("SELECT id, nombre, correo, password, rol FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $user = $resultado->fetch_assoc();
        
        // Verificamos la contraseña encriptada
        if (password_verify($password, $user['password'])) {
            // Guardamos los datos en la sesión
            $_SESSION['usuario'] = $user['nombre'];
            $_SESSION['id_usuario'] = $user['id'];
            $_SESSION['rol'] = $user['rol'];

            // Redirigimos al panel correspondiente según su rol
            switch ($user['rol']) {
                case 'superadmin':
                    header("Location: superadmin.php");
                    break;
                case 'admin':
                    header("Location: admin.php");
                    break;
                case 'productor':
                    header("Location: productor.php");
                    break;
                default:
                    header("Location: index.php");
                    break;
            }
            exit();
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "El correo no está registrado.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legado - Iniciar Sesión</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        body { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh;
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('img/fondo.jpeg');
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
            max-width: 400px; 
            text-align: center; 
            backdrop-filter: blur(5px);
        }
        
        .login-container .logo { font-size: 32px; font-weight: 700; color: var(--verde-oscuro); margin-bottom: 10px; }
        .login-container .logo span { color: var(--verde-principal); }
        .login-container h2 { font-size: 18px; color: var(--cafe-grisaceo); margin-bottom: 30px; font-weight: 500; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--verde-oscuro); margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; outline: none; transition: border 0.3s; box-sizing: border-box; }
        .form-group input:focus { border-color: var(--verde-principal); }
        .error-msg { background: #ffe6e6; color: #cc0000; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; }
        .link-registro { font-size: 13px; margin-top: 15px; display: block; color: var(--verde-principal); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">🌿 <span>Legado</span></div>
        <h2>Inicia sesión en tu cuenta</h2>

        <?php if ($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="usuario">Correo Electrónico</label>
                <input type="email" id="usuario" name="usuario" placeholder="ejemplo@correo.com" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="********" required>
            </div>
            <button type="submit" class="btn btn-primario btn-bloque" style="padding: 12px; font-size: 15px;">Entrar</button>
        </form>
        
        <a href="registro.php" class="link-registro">¿No tienes cuenta? Regístrate aquí</a>

        <!-- BOTÓN PARA EL MANUAL DE USUARIO -->
        <div style="margin-top: 25px; border-top: 1px solid #ddd; padding-top: 20px;">
            <a href="manual_usuario.pdf" target="_blank" download="Manual_Usuario_Legado.pdf" 
               style="display: flex; align-items: center; justify-content: center; gap: 8px; 
                      width: 100%; padding: 10px; background-color: #f4f9f4; color: var(--verde-oscuro); 
                      border: 1px solid var(--verde-principal); border-radius: 8px; 
                      text-decoration: none; font-size: 13px; font-weight: 600; 
                      transition: background-color 0.3s ease; box-sizing: border-box;">
                📄 Descargar Manual de Usuario
            </a>
        </div>
    </div>
</body>
</html>