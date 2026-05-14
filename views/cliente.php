<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/ClienteController.php';

AuthController::verificarSesion();

function e($valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

$clienteController = new ClienteController();
$mensaje = '';
$tipoMensaje = '';
// Campos del CRUD (Sin edad)
$idCliente = ''; $nombres = ''; $apellidos = ''; $correo = ''; $dni = ''; $telefono = ''; $direccion = '';
$modoEditar = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'registrar') {
        $resultado = $clienteController->registrar($_POST);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
        if (!$resultado['ok']) {
            $nombre = trim($_POST['txtNombre'] ?? '');
            $apellido = trim($_POST['txtApellido'] ?? '');
            $correo = trim($_POST['txtCorreo'] ?? '');
            $dni = trim($_POST['txtDni'] ?? '');
            $telefono = trim($_POST['txtTelefono'] ?? '');
            $direccion = trim($_POST['txtDireccion'] ?? '');
        }
    }

    if ($accion === 'actualizar') {
        $resultado = $clienteController->actualizar($_POST);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
        if (!$resultado['ok']) {
            $modoEditar = true;
            $idCliente = trim($_POST['idCliente'] ?? '');
            $nombre = trim($_POST['txtNombre'] ?? '');
            $apellido = trim($_POST['txtApellido'] ?? '');
            $correo = trim($_POST['txtCorreo'] ?? '');
            $dni = trim($_POST['txtDni'] ?? '');
            $telefono = trim($_POST['txtTelefono'] ?? '');
            $direccion = trim($_POST['txtDireccion'] ?? '');
        }
    }

    if ($accion === 'eliminar') {
        $idEliminar = (int)($_POST['idCliente'] ?? 0);
        $resultado = $clienteController->eliminar($idEliminar);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['editar'])) {
    $idEditar = (int)$_GET['editar'];
    $clienteEditar = $clienteController->obtenerPorId($idEditar);
    if ($clienteEditar) {
        $modoEditar = true;
        $idCliente = $clienteEditar['id_cliente'];
        $nombres = $clienteEditar['nombres'];
        $apellidos = $clienteEditar['apellidos'];
        $correo = $clienteEditar['correo'];
        $dni = $clienteEditar['dni'];
        $telefono = $clienteEditar['telefono'];
        $direccion = $clienteEditar['direccion'];
    }
}

$clientes = $clienteController->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema de gestión para Dulces Regionales Doña Solina">
    <meta name="author" content="Manuel Garay - Doña Solina">

    <link rel="stylesheet" href="../assetes/css/style_cliente.css">
    <link rel="icon" href="../imagenes/icono.ico">
    <title>Doña Solina - Home</title>
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/logo.png" alt="Logo Doña Solina">
                <h1>Doña Solina</h1>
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
                    <li><a href="pedidos.php">Pedidos</a></li>
                    <li><a href="producto.php">Productos</a></li>
                    <li><a href="cliente.php">Clientes</a></li>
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
                <li><a href="pedidos.php">Gestión de Pedidos</a></li>
                <li><a href="producto.php">Inventario Dulces</a></li>
                <li><a href="cliente.php">Registro Clientes</a></li>
                <li><a href="reportes.php">Reportes de Venta</a></li>
            </ul>
        </section>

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