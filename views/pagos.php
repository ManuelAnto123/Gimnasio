<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/PagosController.php';

AuthController::verificarSesion();

function e($texto) {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

$pagosCtrl = new PagosController();

$mensaje = '';
$tipoMensaje = '';

// Filtros (GET)
$filtros = [
    'estado' => $_GET['estado'] ?? '',
    'metodo_pago' => $_GET['metodo_pago'] ?? '',
    'q' => $_GET['q'] ?? '',
    'fecha_desde' => $_GET['fecha_desde'] ?? '',
    'fecha_hasta' => $_GET['fecha_hasta'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'registrar') {
        $res = $pagosCtrl->registrar($_POST);
        $mensaje = $res['mensaje'] ?? '';
        $tipoMensaje = !empty($res['ok']) ? 'exito' : 'error';
    }

    if ($accion === 'actualizar') {
        $res = $pagosCtrl->actualizar($_POST);
        $mensaje = $res['mensaje'] ?? '';
        $tipoMensaje = !empty($res['ok']) ? 'exito' : 'error';
    }

    if ($accion === 'eliminar') {
        $idPago = (int)($_POST['id_pago'] ?? 0);
        $res = $pagosCtrl->eliminar($idPago);
        $mensaje = $res['mensaje'] ?? '';
        $tipoMensaje = !empty($res['ok']) ? 'exito' : 'error';
    }
}

$modoEditar = false;
$id_pago = '';
$id_membresia = '';
$metodo_pago = 'efectivo';
$monto = '';
$fecha_pago = date('Y-m-d');
$estado = 'pendiente';

if (isset($_GET['editar'])) {
    $edit = $pagosCtrl->obtenerPorId((int)$_GET['editar']);
    if ($edit) {
        $modoEditar = true;
        $id_pago = (string)$edit['id_pago'];
        $id_membresia = (string)$edit['id_membresia'];
        $metodo_pago = (string)$edit['metodo_pago'];
        $monto = (string)$edit['monto'];
        $fecha_pago = (string)$edit['fecha_pago'];
        $estado = (string)$edit['estado'];
    }
}

$listaPagos = $pagosCtrl->listar($filtros);
$membresias = $pagosCtrl->listarMembresiasActivas();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <link rel="stylesheet" href="../assetes/css/style_cliente.css">
    <link rel="icon" href="../imagenes/icono.ico">
    <title>Gym - Pagos</title>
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
                    <h1><?php echo $modoEditar ? 'Editar Pago' : 'Registro de Pago'; ?></h1>
                    <p><?php echo $modoEditar ? 'Actualiza el pago' : 'Completa el formulario para registrar'; ?></p>
                </div>
                <span class="usuario-activo"><?php echo e($_SESSION['usuario'] ?? 'Admin'); ?></span>
            </div>

            <?php if ($mensaje !== ''): ?>
                <div class="mensaje <?php echo e($tipoMensaje); ?>"><?php echo e($mensaje); ?></div>
            <?php endif; ?>

            <form action="" method="post" class="form-cliente">
                <input type="hidden" name="accion" value="<?php echo $modoEditar ? 'actualizar' : 'registrar'; ?>">
                <input type="hidden" name="id_pago" value="<?php echo e($id_pago); ?>">

                <div class="grid-formulario">
                    <div class="grupo-input">
                        <label>Membresía *</label>
                        <select name="id_membresia" required>
                            <option value="">-- Selecciona --</option>
                            <?php foreach ($membresias as $m): ?>
                                <option value="<?php echo e($m['id_membresia']); ?>" <?php echo ((string)$id_membresia === (string)$m['id_membresia']) ? 'selected' : ''; ?>">
                                    <?php echo e($m['nombres'].' '.$m['apellidos']); ?> (ID: <?php echo e($m['id_membresia']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grupo-input">
                        <label>Método de Pago *</label>
                        <select name="metodo_pago" required>
                            <option value="efectivo" <?php echo $metodo_pago === 'efectivo' ? 'selected' : ''; ?>>Efectivo</option>
                            <option value="tarjeta" <?php echo $metodo_pago === 'tarjeta' ? 'selected' : ''; ?>>Tarjeta</option>
                            <option value="transferencia" <?php echo $metodo_pago === 'transferencia' ? 'selected' : ''; ?>>Transferencia</option>
                        </select>
                    </div>

                    <div class="grupo-input">
                        <label>Monto (S/) *</label>
                        <input type="number" step="0.01" name="monto" value="<?php echo e($monto); ?>" required>
                    </div>

                    <div class="grupo-input">
                        <label>Fecha de Pago *</label>
                        <input type="date" name="fecha_pago" value="<?php echo e($fecha_pago); ?>" required>
                    </div>

                    <div class="grupo-input">
                        <label>Estado *</label>
                        <select name="estado" required>
                            <option value="pagado" <?php echo $estado === 'pagado' ? 'selected' : ''; ?>>Pagado</option>
                            <option value="pendiente" <?php echo $estado === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="cancelado" <?php echo $estado === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                        </select>
                    </div>
                </div>

                <div class="botones-cliente">
                    <button type="submit" class="btn-principal"><?php echo $modoEditar ? 'Guardar Cambios' : 'Registrar Pago'; ?></button>
                    <a href="pagos.php" class="btn-secundario">Cancelar</a>
                </div>
            </form>

            <div class="separador"></div>

            <div class="encabezado-tabla">
                <h2>Buscar / Filtrar Pagos</h2>
            </div>

            <form method="get" class="form-cliente" style="margin-top:10px;">
                <div class="grid-formulario">
                    <div class="grupo-input">
                        <label>Búsqueda (cliente o id)</label>
                        <input type="text" name="q" placeholder="Ej: Juan, 12" value="<?php echo e($filtros['q']); ?>">
                    </div>

                    <div class="grupo-input">
                        <label>Estado</label>
                        <select name="estado">
                            <option value="">Todos</option>
                            <option value="pagado" <?php echo $filtros['estado'] === 'pagado' ? 'selected' : ''; ?>>Pagado</option>
                            <option value="pendiente" <?php echo $filtros['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="cancelado" <?php echo $filtros['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                        </select>
                    </div>

                    <div class="grupo-input">
                        <label>Método</label>
                        <select name="metodo_pago">
                            <option value="">Todos</option>
                            <option value="efectivo" <?php echo $filtros['metodo_pago'] === 'efectivo' ? 'selected' : ''; ?>>Efectivo</option>
                            <option value="tarjeta" <?php echo $filtros['metodo_pago'] === 'tarjeta' ? 'selected' : ''; ?>>Tarjeta</option>
                            <option value="transferencia" <?php echo $filtros['metodo_pago'] === 'transferencia' ? 'selected' : ''; ?>>Transferencia</option>
                        </select>
                    </div>

                    <div class="grupo-input">
                        <label>Fecha desde</label>
                        <input type="date" name="fecha_desde" value="<?php echo e($filtros['fecha_desde']); ?>">
                    </div>

                    <div class="grupo-input">
                        <label>Fecha hasta</label>
                        <input type="date" name="fecha_hasta" value="<?php echo e($filtros['fecha_hasta']); ?>">
                    </div>
                </div>

                <div class="botones-cliente">
                    <button type="submit" class="btn-principal">Aplicar Filtro</button>
                    <a href="pagos.php" class="btn-secundario">Limpiar</a>
                </div>
            </form>

            <div class="separador"></div>

            <div class="encabezado-tabla">
                <h2>Listado de Pagos (<?php echo count($listaPagos); ?>)</h2>
            </div>

            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr style="background:#4b2591; color:white;">
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Plan</th>
                            <th>Fecha</th>
                            <th>Método</th>
                            <th>Monto</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($listaPagos) > 0): ?>
                            <?php foreach ($listaPagos as $p): ?>
                                <tr>
                                    <td><?php echo e($p['id_pago']); ?></td>
                                    <td><?php echo e(($p['nombres'] ?? '').' '.($p['apellidos'] ?? '')); ?></td>
                                    <td><?php echo e($p['nombre_plan'] ?? ''); ?></td>
                                    <td><?php echo e($p['fecha_pago']); ?></td>
                                    <td><?php echo e($p['metodo_pago']); ?></td>
                                    <td>S/ <?php echo number_format((float)($p['monto'] ?? 0), 2); ?></td>
                                    <td><?php echo e($p['estado']); ?></td>
                                    <td class="acciones-tabla">
                                        <a href="pagos.php?editar=<?php echo e($p['id_pago']); ?>" class="btn-editar">Editar</a>
                                        <form action="" method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar pago?');">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="id_pago" value="<?php echo e($p['id_pago']); ?>">
                                            <button type="submit" class="btn-eliminar">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" style="text-align:center;">No hay pagos con los filtros actuales.</td></tr>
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

