<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CORRECCIÓN: Usamos 'username' y 'password' porque así se llaman en el HTML abajo
    $nombre = trim($_POST['username'] ?? ''); 
    $clave = trim($_POST['password'] ?? '');

    if ($nombre === '' || $clave === '') {
        $mensaje = 'Complete todos los campos';
    } else {
        $auth = new AuthController();
        if ($auth->login($nombre, $clave)) {
            header('Location: home.php');
            exit;
        }
        $mensaje = 'Nombre de usuario o clave incorrectos';
    }
} 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Doña Solina</title>
    <link rel="stylesheet" href="../assetes/css/style.css">
    <link rel="icon" href="../imagenes/icono.ico">
</head>
<body>
   <div class="login-wrapper">
    <div class="login-container">
        <div class="login-image-section">
            <img src="../imagenes/logo.png" alt="Doña Solina Logo" class="main-logo">
        </div>

        <div class="login-form-section">
            <div class="form-content">
                <h1>HELLO!</h1>
                <div class="h1-line"></div>
                
                <?php if ($mensaje): ?>
                    <p style="color: red; font-size: 0.8rem; margin-bottom: 10px;"><?php echo $mensaje; ?></p>
                <?php endif; ?>

                <p class="subtitle">Lorem ipsum dolor sit amet, consectetur adipiscing elite.</p>

                <form action="login.php" method="POST">
                    <div class="input-group">
                        <img src="../imagenes/usuario.ico" alt="user" class="input-icon">
                        <input type="text" name="username" placeholder="email or username" required>
                    </div>

                    <div class="input-group">
                        <img src="../imagenes/clave.ico" alt="pass" class="input-icon">
                        <input type="password" name="password" placeholder="password" required>
                    </div>

                    <div class="form-options">
                        <label>
                            <input type="checkbox" name="remember"> Remember
                        </label>
                        <a href="#" class="forgot-pass">Forgot your password?</a>
                    </div>

                    <button type="submit" class="btn-next">NEXT &rarr;</button>
                </form>

                <a href="#" class="create-account">Create account</a>
            </div>
        </div>
    </div>

    <footer class="freepik-credit">
        designed by <strong>freepik</strong>
    </footer>
</div>
</body>
</html>