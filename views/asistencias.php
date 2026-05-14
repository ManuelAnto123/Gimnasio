<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/AsistenciasController.php';

AuthController::verificarSesion();

function e($texto) {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

$asistenciasCtrl = new AsistenciasController();
$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'registrar' || $accion === 'actualizar') {
        $resultado = ($accion === 'registrar')
            ? $asistenciasCtrl->registrar($_POST)
            : $asistenciasCtrl->actualizar($_POST);

        $mensaje = $resultado['mensaje'] ?? '';
        $tipoMensaje = !empty($resultado['ok']) ? 'exito' : 'error';
    }

    if ($accion === 'eliminar') {
        $resultado = $asistenciasCtrl->eliminar((int)($_POST['idAsistencia'] ?? 0));
        $mensaje = $resultado['mensaje'] ?? '';
        $tipoMensaje = !empty($resultado['ok']) ? 'exito' : 'error';
    }
}

$modoEditar = false;
$idAsistencia = '';
$idMembresia = '';
$observaciones = '';

$fecha = date('Y-m-d');
$observaciones = '';


if (isset($_GET['editar'])) {
    $edit = $asistenciasCtrl->obtenerPorId((int)$_GET['editar']);
    if ($edit) {
        $modoEditar = true;
        $idAsistencia = $edit['id_asistencia'];
        $idMembresia = $edit['id_membresia'];
        $fecha = $edit['fecha'];
        $observaciones = $edit['observaciones'] ?? '';
    }
}

$asistencias = $asistenciasCtrl->listar();
$membresias = $asistenciasCtrl->listarMembresiasActivas();
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <link rel="stylesheet" href="../assetes/css/style_cliente.css">
    <link rel="icon" href="../imagenes/icono.ico">
    <title>Gymnasio - Asistencias</title>
</head>
<body>
<header>
    <section class="lineaSuperior">
        <div class="lineaSupIzquierda">
            <img src="../imagenes/logo.png" alt="Logo Gymnasio Manuel Garay">
            <h1>Gymnasio Manuel Garay</h1>
        </div>
        <div class="lineaSupDerecha">
            <span>Bienvenido, <strong><?php echo e($_SESSION['usuario'] ?? 'Admin'); ?></strong></span>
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
            <div class="encabezado-panel">
                <div>
                    <h1><?php echo $modoEditar ? 'Editar Asistencia' : 'Registro de Asistencia'; ?></h1>
                    <p><?php echo $modoEditar ? 'Actualiza la asistencia' : 'Completa el formulario para registrar'; ?></p>
                </div>
                <span class="usuario-activo"><?php echo e($_SESSION['usuario'] ?? 'Admin'); ?></span>
            </div>

            <?php if ($mensaje !== ''): ?>
                <div class="mensaje <?php echo e($tipoMensaje); ?>"><?php echo e($mensaje); ?></div>
            <?php endif; ?>

            <form action="" method="post" class="form-cliente">
                <input type="hidden" name="accion" value="<?php echo $modoEditar ? 'actualizar' : 'registrar'; ?>">
                <input type="hidden" name="idAsistencia" value="<?php echo e($idAsistencia); ?>">

                <div class="grid-formulario">
                    <div class="grupo-input">
                        <label>Membresía *</label>
                        <select name="id_membresia" required>
                            <option value="">-- Selecciona --</option>
                            <?php foreach ($membresias as $m): ?>
                                <option value="<?php echo e($m['id_membresia']); ?>" <?php echo ((string)$idMembresia === (string)$m['id_membresia']) ? 'selected' : ''; ?>>
                                    <?php echo e($m['nombres'].' '.$m['apellidos']); ?> (ID: <?php echo e($m['id_membresia']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grupo-input">
                        <label>Fecha *</label>
                        <input type="date" name="txtFecha" value="<?php echo e($fecha); ?>" required>
                    </div>

                    <div class="grupo-input">
                        <label>Observaciones</label>
                        <textarea name="txtObservaciones" rows="2" style="width:100%;"><?php echo e($observaciones); ?></textarea>
                    </div>
                </div>

                <div class="botones-cliente">
                    <button type="submit" class="btn-principal"><?php echo $modoEditar ? 'Guardar Cambios' : 'Registrar'; ?></button>
                    <a href="asistencias.php" class="btn-secundario">Cancelar</a>
                </div>
            </form>

            <div class="separador"></div>

            <div class="encabezado-tabla">
                <h2>Listado de Asistencias (<?php echo count($asistencias); ?>)</h2>
            </div>

            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Membresía</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Observaciones</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($asistencias) > 0): ?>
                            <?php foreach ($asistencias as $a): ?>
                                <tr>
                                    <td><?php echo e($a['id_asistencia']); ?></td>
                                    <td><?php echo e($a['id_membresia']); ?></td>
                                    <td><?php echo e(($a['nombres'] ?? '').' '.($a['apellidos'] ?? '')); ?></td>
                                    <td><?php echo e($a['fecha']); ?></td>
                                    <td><?php echo e($a['observaciones'] ?? ''); ?></td>
                                    <td class="acciones-tabla">
                                        <a href="asistencias.php?editar=<?php echo e($a['id_asistencia']); ?>" class="btn-editar">Editar</a>
                                        <form action="" method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar?');">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="idAsistencia" value="<?php echo e($a['id_asistencia']); ?>">
                                            <button type="submit" class="btn-eliminar">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center;">No hay registros de asistencias.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<footer>
    <section class="contacto">
        <p>© 2026 Gymnasio Manuel Garay - Pucallpa</p>
    </section>
</footer>
</body>
</html>

