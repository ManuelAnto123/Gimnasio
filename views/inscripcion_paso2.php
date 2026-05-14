<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../controller/InscripcionController.php';
$ctrl = new InscripcionController();

$id_plan = (int)($_SESSION['insc_id_plan'] ?? 0);
$id_cliente = (int)($_SESSION['insc_id_cliente'] ?? 0);

if ($id_plan <= 0 || $id_cliente <= 0) {
    header('Location: Pagina.php');
    exit;
}

$det = $_SESSION['insc_detalles_plan'] ?? null;

$mensaje = '';
$tipo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear_membresia') {
    // fecha_inicio
    $res = $ctrl->asignarMembresia($_POST);
    $mensaje = $res['mensaje'] ?? '';
    $tipo = !empty($res['ok']) ? 'exito' : 'error';

    if (!empty($res['ok'])) {
        header('Location: inscripcion_paso3.php');
        exit;
    }
}

// Si aún no hay detalles, los pintamos básicos consultando sesión luego del submit
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../assetes/css/style_cliente.css">
  <link rel="icon" href="../imagenes/icono.ico">
  <title>Inscripción - Paso 2</title>
</head>
<body>
<main>
  <section class="contenido">
    <div class="panel-clientes">
      <div class="encabezado-panel">
        <h2>Paso 2: Plan y vencimiento</h2>
      </div>

      <?php if ($mensaje !== ''): ?>
        <div class="mensaje <?php echo htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <form action="" method="POST" class="form-cliente">
        <input type="hidden" name="accion" value="crear_membresia">

        <div class="grid-formulario">
          <div class="grupo-input">
            <label>Plan seleccionado</label>
            <input type="text" value="<?php echo htmlspecialchars($det['nombre_plan'] ?? 'Plan'); ?>" disabled>
          </div>

          <div class="grupo-input">
            <label>Fecha de inicio *</label>
            <input type="date" name="fecha_inicio" value="<?php echo date('Y-m-d'); ?>" required>
          </div>

          <div class="grupo-input">
            <label>Fecha de vencimiento</label>
            <input type="text" value="<?php echo htmlspecialchars($det['fecha_vencimiento'] ?? 'Se calculará'); ?>" disabled>
          </div>

          <div class="grupo-input">
            <label>Monto (S/)</label>
            <input type="number" step="0.01" value="<?php echo htmlspecialchars($det['precio'] ?? ''); ?>" disabled>
          </div>
        </div>

        <div class="botones-cliente">
          <a href="inscripcion_paso1.php" class="btn-secundario">Atrás</a>
          <button type="submit" class="btn-principal">Continuar</button>
        </div>
      </form>
    </div>
  </section>
</main>
</body>
</html>

