<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/ClienteController.php';

// Verificación de sesión
AuthController::verificarSesion();

// Función auxiliar para escapar HTML (e)
function e($texto) {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

$clienteController = new ClienteController();
$mensaje = '';
$tipoMensaje = '';

// Lógica de procesamiento de datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    if ($accion === 'registrar' || $accion === 'actualizar') {
        $resultado = ($accion === 'registrar') 
            ? $clienteController->registrar($_POST) 
            : $clienteController->actualizar($_POST);
        
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
    }

    if ($accion === 'eliminar') {
        $resultado = $clienteController->eliminar((int)$_POST['idCliente']);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
    }
}

// Cargar datos para edición
$modoEditar = false;
$idCliente = '';
$nombres = ''; $apellidos = ''; $dni = ''; $correo = ''; $telefono = '';

if (isset($_GET['editar'])) {
    $clienteEdit = $clienteController->obtenerPorId((int)$_GET['editar']);
    if ($clienteEdit) {
        $modoEditar = true;
        $idCliente = $clienteEdit['id_cliente'];
        $nombres = $clienteEdit['nombres'];
        $apellidos = $clienteEdit['apellidos'];
        $dni = $clienteEdit['dni'];
        $correo = $clienteEdit['correo'];
        $telefono = $clienteEdit['telefono'];
    }
}

$clientes = $clienteController->listar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <link rel="stylesheet" href="../assetes/css/style_cliente.css"> <!-- Asegúrate que aquí estén los estilos de image_849057.png -->
    <link rel="icon" href="../imagenes/icono.ico">
    <title>Gymnasio Manuel Garay - Clientes</title>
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
                    <input type="text" placeholder="Filtrar clientes...">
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

        <!-- TU SECCIÓN DE CONTENIDO MANTENIDA SEGÚN LO SOLICITADO -->
        <section class="contenido">
            <div class="panel-clientes">
                <div class="encabezado-panel">
                    <div>
                        <h1><?php echo $modoEditar ? 'Editar Cliente' : 'Registro de Cliente'; ?></h1>
                        <p><?php echo $modoEditar ? 'Actualiza los datos del cliente' : 'Completa el formulario para registrar'; ?></p>
                    </div>
                    <span class="usuario-activo"><?php echo e($_SESSION['usuario'] ?? 'Admin'); ?></span>
                </div>

                <?php if ($mensaje !== ''): ?>
                    <div class="mensaje <?php echo e($tipoMensaje); ?>"><?php echo e($mensaje); ?></div>
                <?php endif; ?>

                <form action="" method="post" class="form-cliente">
                    <input type="hidden" name="accion" value="<?php echo $modoEditar ? 'actualizar' : 'registrar'; ?>">
                    <input type="hidden" name="idCliente" value="<?php echo e($idCliente); ?>">
                    
                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Nombre *</label>
                            <input type="text" name="txtNombre" value="<?php echo e($nombres); ?>" required>
                        </div>
                        <div class="grupo-input">
                            <label>Apellido *</label>
                            <input type="text" name="txtApellido" value="<?php echo e($apellidos); ?>" required>
                        </div>
                        <div class="grupo-input">
                            <label>DNI *</label>
                            <input type="text" name="txtDni" value="<?php echo e($dni); ?>" required>
                        </div>
                        <div class="grupo-input">
                            <label>Correo *</label>
                            <input type="email" name="txtCorreo" value="<?php echo e($correo); ?>" required>
                        </div>
                        <div class="grupo-input">
                            <label>Teléfono *</label>
                            <input type="text" name="txtTelefono" value="<?php echo e($telefono); ?>" required>
                        </div>
                    </div>

                    <div class="botones-cliente">
                        <button type="submit" class="btn-principal"><?php echo $modoEditar ? 'Guardar Cambios' : 'Registrar'; ?></button>
                        <a href="cliente.php" class="btn-secundario">Cancelar</a>
                    </div>
                </form>

                <div class="separador"></div>

                <div class="encabezado-tabla">
                    <h2>Listado de Clientes (<?php echo count($clientes); ?>)</h2>
                </div>

                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>DNI</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($clientes) > 0): ?>
                                <?php foreach ($clientes as $c): ?>
                                    <tr>
                                        <td><?php echo e($c['id_cliente']); ?></td>
                                        <td><?php echo e($c['nombres'] . ' ' . $c['apellidos']); ?></td>
                                        <td><?php echo e($c['dni']); ?></td>
                                        <td><?php echo e($c['correo']); ?></td>
                                        <td><?php echo e($c['telefono']); ?></td>
                                        <td class="acciones-tabla">
                                            <a href="cliente.php?editar=<?php echo e($c['id_cliente']); ?>" class="btn-editar">Editar</a>
                                            <form action="" method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="idCliente" value="<?php echo e($c['id_cliente']); ?>">
                                                <button type="submit" class="btn-eliminar">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align:center;">No hay registros de clientes.</td></tr>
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