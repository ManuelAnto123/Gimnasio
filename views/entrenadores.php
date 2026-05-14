<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/EntrenadoresController.php';

AuthController::verificarSesion();

function e($texto) {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

$entrenadorCtrl = new EntrenadoresController();
$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'registrar' || $accion === 'actualizar') {
        $resultado = ($accion === 'registrar')
            ? $entrenadorCtrl->registrar($_POST)
            : $entrenadorCtrl->actualizar($_POST);

        $mensaje = $resultado['mensaje'] ?? '';
        $tipoMensaje = !empty($resultado['ok']) ? 'exito' : 'error';
    }

    if ($accion === 'eliminar') {
        $resultado = $entrenadorCtrl->eliminar((int)($_POST['idEntrenador'] ?? 0));
        $mensaje = $resultado['mensaje'] ?? '';
        $tipoMensaje = !empty($resultado['ok']) ? 'exito' : 'error';
    }
}

$modoEditar = false;
$idEntrenador = '';
$nombres = '';
$apellidos = '';
$especialidad = '';
$telefono = '';
$correo = '';
$estado = 'activo';

if (isset($_GET['editar'])) {
    $entrenadorEdit = $entrenadorCtrl->obtenerPorId((int)$_GET['editar']);
    if ($entrenadorEdit) {
        $modoEditar = true;
        $idEntrenador = $entrenadorEdit['id_entrenador'];
        $nombres = $entrenadorEdit['nombres'];
        $apellidos = $entrenadorEdit['apellidos'];
        $especialidad = $entrenadorEdit['especialidad'] ?? '';
        $telefono = $entrenadorEdit['telefono'] ?? '';
        $correo = $entrenadorEdit['correo'] ?? '';
        $estado = $entrenadorEdit['estado'] ?? 'activo';
    }
}

$entrenadores = $entrenadorCtrl->listar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <link rel="stylesheet" href="../assetes/css/style_cliente.css">
    <link rel="icon" href="../imagenes/icono.ico">
    <title>Gymnasio Manuel Garay - Entrenadores</title>
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/logo.png" alt="Logo Gymnasio Manuel Garay">
                <h1>Gymnasio Manuel Garay</h1>
            </div>
            <div class="lineaSupDerecha">
                <span>Bienvenido, <strong><?php echo e($_SESSION['usuario']); ?></strong></span>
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
                    <img src="../imagenes/lupa.png" alt="Buscar">
                    <input type="text" placeholder="Filtrar entrenadores...">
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
            <div class="panel-clientes">
                <div class="encabezado-panel">
                    <div>
                        <h1><?php echo $modoEditar ? 'Editar Entrenador' : 'Registro de Entrenador'; ?></h1>
                        <p><?php echo $modoEditar ? 'Actualiza los datos del entrenador' : 'Completa el formulario para registrar'; ?></p>
                    </div>
                    <span class="usuario-activo"><?php echo e($_SESSION['usuario'] ?? 'Admin'); ?></span>
                </div>

                <?php if ($mensaje !== ''): ?>
                    <div class="mensaje <?php echo e($tipoMensaje); ?>"><?php echo e($mensaje); ?></div>
                <?php endif; ?>

                <form action="" method="post" class="form-cliente">
                    <input type="hidden" name="accion" value="<?php echo $modoEditar ? 'actualizar' : 'registrar'; ?>">
                    <input type="hidden" name="idEntrenador" value="<?php echo e($idEntrenador); ?>">

                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Nombres *</label>
                            <input type="text" name="txtNombres" value="<?php echo e($nombres); ?>" required>
                        </div>

                        <div class="grupo-input">
                            <label>Apellidos *</label>
                            <input type="text" name="txtApellidos" value="<?php echo e($apellidos); ?>" required>
                        </div>

                        <div class="grupo-input">
                            <label>Especialidad</label>
                            <input type="text" name="txtEspecialidad" value="<?php echo e($especialidad); ?>">
                        </div>

                        <div class="grupo-input">
                            <label>Teléfono</label>
                            <input type="text" name="txtTelefono" value="<?php echo e($telefono); ?>">
                        </div>

                        <div class="grupo-input">
                            <label>Correo</label>
                            <input type="email" name="txtCorreo" value="<?php echo e($correo); ?>">
                        </div>

                        <div class="grupo-input">
                            <label>Estado</label>
                            <select name="txtEstado">
                                <option value="activo" <?php echo $estado === 'activo' ? 'selected' : ''; ?>>activo</option>
                                <option value="inactivo" <?php echo $estado === 'inactivo' ? 'selected' : ''; ?>>inactivo</option>
                            </select>
                        </div>
                    </div>

                    <div class="botones-cliente">
                        <button type="submit" class="btn-principal"><?php echo $modoEditar ? 'Guardar Cambios' : 'Registrar'; ?></button>
                        <a href="entrenadores.php" class="btn-secundario">Cancelar</a>
                    </div>
                </form>

                <div class="separador"></div>

                <div class="encabezado-tabla">
                    <h2>Listado de Entrenadores (<?php echo count($entrenadores); ?>)</h2>
                </div>

                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Entrenador</th>
                                <th>Especialidad</th>
                                <th>Teléfono</th>
                                <th>Correo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($entrenadores) > 0): ?>
                                <?php foreach ($entrenadores as $en): ?>
                                    <tr>
                                        <td><?php echo e($en['id_entrenador']); ?></td>
                                        <td><?php echo e($en['nombres'] . ' ' . $en['apellidos']); ?></td>
                                        <td><?php echo e($en['especialidad'] ?? ''); ?></td>
                                        <td><?php echo e($en['telefono'] ?? ''); ?></td>
                                        <td><?php echo e($en['correo'] ?? ''); ?></td>
                                        <td><?php echo e($en['estado'] ?? 'activo'); ?></td>
                                        <td class="acciones-tabla">
                                            <a href="entrenadores.php?editar=<?php echo e($en['id_entrenador']); ?>" class="btn-editar">Editar</a>
                                            <form action="" method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="idEntrenador" value="<?php echo e($en['id_entrenador']); ?>">
                                                <button type="submit" class="btn-eliminar">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" style="text-align:center;">No hay registros de entrenadores.</td></tr>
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

