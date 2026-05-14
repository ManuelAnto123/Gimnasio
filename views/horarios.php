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
    <title>Horarios - GYM TOTAL</title>
    <link rel="stylesheet" href="../assetes/css/style_pagina.css">
    <style>
        /* Estilos específicos para la tabla de horarios */
        .schedule-container {
            padding: 50px 5%;
            background-color: #f9f9f9;
        }
        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .schedule-table th, .schedule-table td {
            padding: 15px;
            text-align: center;
            border: 1px solid #ddd;
        }
        .schedule-table th {
            background-color: #333;
            color: white;
            text-transform: uppercase;
        }
        .class-name {
            font-weight: bold;
            color: #d32f2f; /* Un color llamativo para la actividad */
            display: block;
        }
        .trainer-name {
            font-size: 0.85em;
            color: #666;
        }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
<header>
    <nav class="navbar">
        <div class="logo">💪 GYM TOTAL</div>
        <ul class="nav-links">
            <li><a href="Pagina.php">Planes</a></li>
            <li><a href="horarios.php" class="active">Horarios</a></li>
            <li><a href="entrenadores.php">Entrenadores</a></li>
            <li><a href="login.php" class="btn-login">Iniciar sesión</a></li>
        </ul>
    </nav>
    <div class="sub-nav">
        <ul>
            <li><a href="Pagina.php#planes">Planes</a></li>
            <li><a href="#">Clases Grupales</a></li>
            <li><a href="nosotros.php">Nosotros</a></li>
            <li><a href="login.php">Sistema</a></li>
        </ul>
    </div>
</header>

<main>
    <section class="hero" style="min-height: 40vh;">
        <div class="hero-container">
            <div class="hero-image">
                <div class="circle-icon">
                    <img src="../imagenes/logo2.png" alt="Logo Gym" class="hero-logo">
                </div>
            </div>
            <div class="hero-text" style="max-width: 700px;">
                <h1>Nuestros Horarios</h1>
                <p>
                    Organiza tu semana y no pierdas ni un solo entrenamiento. 
                    Contamos con una amplia variedad de clases grupales diseñadas para todos los niveles.
                </p>
            </div>
        </div>
    </section>

    <section class="schedule-container">
        <h2 style="text-align: center; margin-bottom: 30px;">Cronograma de Clases</h2>
        <div style="overflow-x: auto;">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Hora</th>
                        <th>Lunes</th>
                        <th>Martes</th>
                        <th>Miércoles</th>
                        <th>Jueves</th>
                        <th>Viernes</th>
                        <th>Sábado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>07:00 AM</td>
                        <td><span class="class-name">Funcional</span><span class="trainer-name">Juan P.</span></td>
                        <td><span class="class-name">Yoga</span><span class="trainer-name">María L.</span></td>
                        <td><span class="class-name">Funcional</span><span class="trainer-name">Juan P.</span></td>
                        <td><span class="class-name">Yoga</span><span class="trainer-name">María L.</span></td>
                        <td><span class="class-name">Funcional</span><span class="trainer-name">Juan P.</span></td>
                        <td><span class="class-name">Cardio Mix</span><span class="trainer-name">Equipo</span></td>
                    </tr>
                    <tr>
                        <td>09:00 AM</td>
                        <td><span class="class-name">Zumba</span><span class="trainer-name">Ana R.</span></td>
                        <td><span class="class-name">Spinning</span><span class="trainer-name">Carlos T.</span></td>
                        <td><span class="class-name">Zumba</span><span class="trainer-name">Ana R.</span></td>
                        <td><span class="class-name">Spinning</span><span class="trainer-name">Carlos T.</span></td>
                        <td><span class="class-name">Zumba</span><span class="trainer-name">Ana R.</span></td>
                        <td><span class="class-name">Full Body</span><span class="trainer-name">Carlos T.</span></td>
                    </tr>
                    <tr>
                        <td>06:00 PM</td>
                        <td><span class="class-name">Crossfit</span><span class="trainer-name">Marcos S.</span></td>
                        <td><span class="class-name">Boxeo</span><span class="trainer-name">Luis K.</span></td>
                        <td><span class="class-name">Crossfit</span><span class="trainer-name">Marcos S.</span></td>
                        <td><span class="class-name">Boxeo</span><span class="trainer-name">Luis K.</span></td>
                        <td><span class="class-name">Crossfit</span><span class="trainer-name">Marcos S.</span></td>
                        <td>---</td>
                    </tr>
                    <tr>
                        <td>08:00 PM</td>
                        <td><span class="class-name">Tonificación</span><span class="trainer-name">Elena G.</span></td>
                        <td><span class="class-name">GAP</span><span class="trainer-name">Elena G.</span></td>
                        <td><span class="class-name">Tonificación</span><span class="trainer-name">Elena G.</span></td>
                        <td><span class="class-name">GAP</span><span class="trainer-name">Elena G.</span></td>
                        <td><span class="class-name">Baile</span><span class="trainer-name">Ana R.</span></td>
                        <td>---</td>
                    </tr>
                </tbody>
            </table>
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
            <h4>Horario General</h4>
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