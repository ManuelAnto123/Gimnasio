<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../controller/InscripcionController.php';
$ctrl = new InscripcionController();

$mensaje = '';
$tipo = '';

$id_plan = (int)($_SESSION['insc_id_plan'] ?? 0);
if ($id_plan <= 0) {
    header('Location: Pagina.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'guardar_cliente') {
    $res = $ctrl->registrarCliente($_POST);
    $mensaje = $res['mensaje'] ?? '';
    $tipo = !empty($res['ok']) ? 'exito' : 'error';

    if (!empty($res['ok'])) {
        header('Location: inscripcion_paso2.php');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assetes/css/style_cliente.css">
  <link rel="icon" href="../imagenes/icono.ico">
  <title>Inscripción - Paso 1</title>
</head>
<body>
<header>
  <div class="panel-clientes" style="margin:0; border:none; background:transparent;">
    <h1>Inscripción</h1>
    <p>Paso 1: Tus datos</p>
  </div>
</header>

<main>
  <section class="contenido">
    <div class="panel-clientes">
      <div class="encabezado-panel">
        <h2>Completa tus datos</h2>
      </div>

      <?php if ($mensaje !== ''): ?>
        <div class="mensaje <?php echo htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <form action="" method="POST" class="form-cliente">
        <input type="hidden" name="accion" value="guardar_cliente">
        <div class="grid-formulario">
          <div class="grupo-input">
            <label>Nombres *</label>
            <input type="text" name="txtNombre" required>
          </div>
          <div class="grupo-input">
            <label>Apellidos *</label>
            <input type="text" name="txtApellido" required>
          </div>
          <div class="grupo-input">
            <label>DNI *</label>
            <input type="text" name="txtDni" required>
          </div>
          <div class="grupo-input">
            <label>Teléfono</label>
            <input type="text" name="txtTelefono">
          </div>
          <div class="grupo-input">
            <label>Correo</label>
            <input type="email" name="txtCorreo">
          </div>
        </div>

        <div class="botones-cliente">
          <a href="Pagina.php" class="btn-secundario">Cancelar</a>
          <button type="submit" class="btn-principal">Continuar</button>
        </div>
      </form>
    </div>
  </section>
</main>
</body>
</html>

