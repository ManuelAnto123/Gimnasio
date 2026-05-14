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
                <li><a href="horarios.php">Horarios</a></li>
                <li><a href="entrenadores.php">Entrenadores</a></li>


                <li><a href="login.php" class="btn-login">Iniciar sesión</a></li>
            </ul>
        </nav>
        <div class="sub-nav">
            <ul>
                <li><a href="#planes">Planes</a></li>
                <li><a href="clasesgrupales.php">Clases Grupales</a></li>
                <li><a href="nosotros.php">Nosotros</a></li>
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
    <?php
        require_once __DIR__ . '/../controller/PlanController.php';
        $planCtrl = new PlanController();
        $planes = $planCtrl->listar();
    ?>

    <section id="planes" class="services">
        <div class="section-tag">Planes disponibles</div>
        <h2>Membresías para tu transformación</h2>
        <p class="subtitle">Cada tarjeta permite iniciar una solicitud de inscripción para el plan seleccionado.</p>

        <div class="grid-planes">
            <?php foreach ($planes as $p): ?>
                <div class="card">
                    <div class="card-icon">⚡</div>
                    <h3><?php echo htmlspecialchars($p['nombre_plan'] ?? 'Plan'); ?></h3>
                    <p><?php echo htmlspecialchars($p['descripcion'] ?? ''); ?></p>
                    <div class="price">S/ <?php echo number_format((float)($p['precio'] ?? 0), 2); ?></div>
                    <a class="btn-card" href="inscripcion_start.php?id_plan=<?php echo urlencode((string)($p['id_plan'] ?? '')); ?>">Incribirme</a>
                </div>
            <?php endforeach; ?>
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