<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gimnasio - Planes y Membresías</title>
    <link rel="stylesheet" href="../assetes/css/style_pagina.css">
</head>
<body>
    <!-- Navbar similar a BC PETs -->
    <header>
        <nav class="navbar">
            <div class="logo">💪 GYM TOTAL</div>
            <ul class="nav-links">
                <li><a href="#">Beneficios</a></li>
                <li><a href="#">Horarios</a></li>
                <li><a href="#">Entrenadores</a></li>
                <li><a href="login.php" class="btn-login">Iniciar sesión</a></li>
            </ul>
        </nav>
        <div class="sub-nav">
            <ul>
                <li><a href="#">Planes</a></li>
                <li><a href="#">Clases Grupales</a></li>
                <li><a href="#">Nosotros</a></li>
                <li><a href="login.php">Sistema</a></li>
            </ul>
        </div>
    </header>

    <!-- Hero Section (Inspirado en image_85f0dc.jpg) -->
<section class="hero">
    <div class="hero-container">
        <div class="hero-image">
            <div class="circle-icon">
                <!-- Se reemplaza el emoji por la etiqueta img -->
                <img src="../imagenes/logo2.png" alt="Logo Gym" class="hero-logo">
            </div>
        </div>
        <div class="hero-text">
            <h1>Entrenamiento inteligente y organizado</h1>
            <p>Alcanza tus metas con nuestros planes personalizados. Inscríbete hoy y el equipo de GYM TOTAL confirmará tu suscripción.</p>
            <a href="#planes" class="btn-main">Ver planes</a>
        </div>
    </div>
</section>

    <!-- Sección de Planes (Inspirado en image_85f09c.jpg) -->
    <section id="planes" class="services">
        <div class="section-tag">Planes disponibles</div>
        <h2>Membresías para tu transformación</h2>
        <p class="subtitle">Cada tarjeta permite iniciar una solicitud de inscripción para el plan seleccionado.</p>

        <div class="grid-planes">
            <!-- Plan Mensual -->
            <div class="card">
                <div class="card-icon">⚡</div>
                <h3>Plan Mensual</h3>
                <p>Acceso total a máquinas y área de pesas por 30 días calendario.</p>
                <div class="price">S/ 80.00</div>
                <button class="btn-card">Inscribirse</button>
            </div>

            <!-- Plan Trimestral -->
            <div class="card">
                <div class="card-icon">🔥</div>
                <h3>Plan Trimestral</h3>
                <p>3 meses de entrenamiento con evaluación física inicial incluida.</p>
                <div class="price">S/ 210.00</div>
                <button class="btn-card">Inscribirse</button>
            </div>

            <!-- Plan Anual -->
            <div class="card">
                <div class="card-icon">🏆</div>
                <h3>Plan Anual</h3>
                <p>El mejor valor. Acceso todo el año, clases grupales y 1 mes de regalo.</p>
                <div class="price">S/ 750.00</div>
                <button class="btn-card">Inscribirse</button>
            </div>
        </div>
    </section>

    <!-- Footer (Inspirado en image_85f07e.jpg) -->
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