<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../controller/AuthController.php';

// Esto verifica que el usuario realmente pasó por el login
AuthController::verificarSesion();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema de gestión para Dulces Regionales Doña Solina">
    <meta name="author" content="Manuel Garay -Gymnasio Manuel Garay">

    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <link rel="icon" href="../imagenes/icono.ico">
    <title>Gymnasio Manuel Garay - Home</title>
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/logo.png" alt="Logo Gymnasio Manuel Garay">
                <h1>Gymnasio Manuel Garay</h1>
            </div>
            <div class="lineaSupDerecha">
                <span>Bienvenido, <strong><?php echo $_SESSION['usuario']; ?></strong></span>
                <a href="logout.php">Cerrar Sesión</a>
            </div>
        </section>
        <section class="lineaInferior">
           <nav>
                <ul>
                    <li><a href="home.php">Inicio</a></li>
                    <li><a href="membresias.php">Membresías</a></li>
                    <li><a href="asistencias.php">Asistencias</a></li>
                    <li><a href="cliente.php">Clientes</a></li>
                    <li><a href="entrenadores.php">Entrenadores</a></li>
                </ul>
            </nav>
            <div class="buscar">
                <div class="cajaBuscar">
                    <button>Buscar</button>
                    <img src="../imagenes/lupa.png" alt="icono de buscar">
                    <input type="text" name="txtBuscar" id="txtBuscar" placeholder="Buscar producto o pedido...">
                </div>
            </div>
        </section>
    </header>

    <main>
        <section class="menu_vertical">
    <ul>
        <li><a href="home.php">Dashboard</a></li>
        <li><a href="cliente.php">Gestión de Clientes</a></li>
        <li><a href="membresias.php">Planes y Membresías</a></li>
        <li><a href="asistencias.php">Control de Asistencia</a></li>
        <li><a href="entrenadores.php">Cuerpo Técnico</a></li>
        <li><a href="pagos.php">Pagos y Facturación</a></li>
    </ul>
</section>

        <section class="contenido">
            <div class="cajaContenido">
                <img src="../imagenes/logo.png" alt="Logo Doña Solina">
                <h1>Sistema de Ventas Doña Solina v1.0</h1>
                <p>Gestión integral de dulces regionales, café, cacao y artesanías.</p>
                <span>"Calidad regional en cada detalle"</span>
            </div>
        </section>
    </main>

    <footer>
        <section class="redes_sociales">
            <div class="redes">
                <img src="../imagenes/facebook.png" alt="FB"><a href="#">Facebook</a>
            </div>
            <div class="redes">
                <img src="../imagenes/whatsapp.png" alt="WA"><a href="#">Whatsapp</a>
            </div>
            <div class="redes">
                <img src="../imagenes/instagram.png" alt="IG"><a href="#">Instagram</a>
            </div>
        </section>
        <section class="contacto">
            <p>© 2026 Doña Solina - Dulces Regionales</p>
            <a href="quienes.php">Nuestra Historia</a>
            <a href="contacto.php">Soporte Técnico</a>
        </section>
    </footer>
</body>
</html>