<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - GYM TOTAL</title>
    <link rel="stylesheet" href="../assetes/css/style_pagina.css">
</head>
<body>
<header>
    <nav class="navbar">
        <div class="logo">💪 GYM TOTAL</div>
        <ul class="nav-links">
            <li><a href="Pagina.php">Planes</a></li>
            <li><a href="horarios.php">Horarios</a></li>

            <li><a href="entrenadores.php">Entrenadores</a></li>
            <li><a href="login.php" class="btn-login">Iniciar sesión</a></li>
        </ul>
    </nav>
    <div class="sub-nav">
        <ul>
            <li><a href="Pagina.php#planes">Planes</a></li>
            <li><a href="clasesgrupales.php">Clases Grupales</a></li>
            <li><a href="nosotros.php">Nosotros</a></li>
            <li><a href="login.php">Sistema</a></li>
        </ul>
    </div>
</header>

<main>
    <section class="hero" style="min-height: 60vh;">
        <div class="hero-container">
            <div class="hero-image">
                <div class="circle-icon">
                    <img src="../imagenes/logo2.png" alt="Logo Gym" class="hero-logo">
                </div>
            </div>
            <div class="hero-text" style="max-width: 700px;">
                <h1>Nosotros</h1>

                <p>
                    En <strong>GYM TOTAL</strong> creemos que el entrenamiento debe ser inteligente, constante y
                    guiado por profesionales. Nuestro objetivo es ayudarte a transformar tu estilo de vida con
                    rutinas personalizadas, seguimiento y un ambiente motivador.
                </p>

                <p>
                    Contamos con instalaciones pensadas para tu comodidad y asesoría para que progreses de forma segura.
                </p>

               
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="footer-content">
        <div class="footer-column">
            <h4>GYM TOTAL</h4>
            <p>Cuidamos tu salud y bienestar con entrenamiento responsable y profesional.</p>
        </div>
        <div class="footer-column">
            <h4>Contacto</h4>
            <p>📍 Av. Principal #123, Pucallpa</p>
            <p>📞 (555) 987-6543</p>
        </div>
        <div class="footer-column">
            <h4>Horario</h4>
            <p>Lunes a Viernes: 6:00 AM - 10:00 PM</p>
            <p>Sábado: 8:00 AM - 4:00 PM</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2026 GYM TOTAL. Todos los derechos reservados.</p>
    </div>
</footer>
</body>
</html>

