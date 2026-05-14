<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/PlanController.php';
require_once __DIR__ . '/../controller/MenbresiaController.php';

require_once __DIR__ . '/../controller/ClienteController.php';

AuthController::verificarSesion();

$planCtrl = new PlanController();
$memCtrl = new MembresiaController();
$cliCtrl = new ClienteController();

// Lógica de Post (Registro de Plan o Asignación de Membresía)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['btnRegistrarPlan'])) {
        $planCtrl->registrar($_POST);
    }
    if (isset($_POST['btnAsignarMembresia'])) {
        $memCtrl->asignarMembresia($_POST['id_cliente'], $_POST['id_plan'], $_POST['fecha_inicio']);
    }
}

$listaPlanes = $planCtrl->listar();
$listaClientes = $cliCtrl->listar();
$listaMembresias = $memCtrl->listarTodo();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <link rel="stylesheet" href="../assetes/css/style_cliente.css"> 
      <link rel="icon" href="../imagenes/icono.ico">
    <title>Planes y Membresías - GYM</title>
</head>
<body>
    <!-- Header igual al de image_847975.png -->
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/logo.png" alt="Logo">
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
        </section>
    </header>

    <main>
        <!-- Menú Lateral -->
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
            <div class="panel-clientes">
                <!-- SECCIÓN 1: CONFIGURACIÓN DE PLANES -->
                <div class="encabezado-panel">
                    <h2>1. Configuración de Planes Tarifarios</h2>
                </div>
                <form action="" method="POST" class="form-cliente">
                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Nombre del Plan</label>
                            <input type="text" name="txtNombre" placeholder="Ej: Plan Mensual" required>
                        </div>
                        <div class="grupo-input">
                            <label>Precio (S/)</label>
                            <input type="number" step="0.10" name="txtPrecio" required>
                        </div>
                         <div class="grupo-input">
                            <label>Descripción</label>
                            <input type="text" name="txtDescripcion" placeholder="Ej: Incluye acceso a todas las instalaciones" required>
                        </div>
                        <div class="grupo-input">
                            <label>Duración (Meses)</label>
                            <input type="number" name="txtDuracion" required>
                        </div>
                        <div class="grupo-input">
                            <label>Tipo</label>
                            <select name="txtTipo">
                                <option value="mensual">Mensual</option>
                                <option value="trimestral">Trimestral</option>
                                <option value="anual">Anual</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="btnRegistrarPlan" class="btn-principal" style="margin-top:10px;">Guardar Plan</button>
                </form>

                <div class="separador" style="margin: 30px 0; border-top: 2px dashed #ccc;"></div>

                <!-- SECCIÓN 2: ASIGNACIÓN A CLIENTES -->
                <div class="encabezado-panel">
                    <h2>2. Asignar Membresía a Cliente</h2>
                </div>
                <form action="" method="POST" class="form-cliente">
                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Cliente</label>
                            <select name="id_cliente" required>
                                <?php foreach($listaClientes as $c): ?>
                                    <option value="<?php echo $c['id_cliente']; ?>"><?php echo $c['nombres']." ".$c['apellidos']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label>Plan</label>
                            <select name="id_plan" required>
                                <?php foreach($listaPlanes as $p): ?>
                                    <option value="<?php echo $p['id_plan']; ?>"><?php echo $p['nombre_plan']." (S/ ".$p['precio'].")"; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label>Fecha de Inicio</label>
                            <input type="date" name="fecha_inicio" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="grupo-input" style="display:flex; align-items:flex-end;">
                            <button type="submit" name="btnAsignarMembresia" class="btn-principal">Activar Membresía</button>
                        </div>
                    </div>
                </form>

                <!-- TABLA DE CONTROL -->
                <div class="encabezado-tabla" style="margin-top:30px;">
                    <h3>Membresías Vigentes</h3>
                </div>
                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr style="background:#4b2591; color:white;">
                                <th>Cliente</th>
                                <th>Plan</th>
                                <th>Vencimiento</th>
                                <th>Estado</th>
                                <th>Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($listaMembresias as $m): ?>
                            <tr>
                                <td><?php echo $m['nombres']." ".$m['apellidos']; ?></td>
                                <td><?php echo $m['nombre_plan']; ?></td>
                                <td style="color:red; font-weight:bold;"><?php echo $m['fecha_fin']; ?></td>
                                <td><span class="estado-<?php echo $m['estado']; ?>"><?php echo strtoupper($m['estado']); ?></span></td>
                                <td>S/ <?php echo number_format($m['costo'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</body>
</html>