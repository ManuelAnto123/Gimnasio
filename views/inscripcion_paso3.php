<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../controller/InscripcionController.php';
$ctrl = new InscripcionController();

if (empty($_SESSION['insc_id_membresia']) || empty($_SESSION['insc_detalles_plan'])) {
    header('Location: Pagina.php');
    exit;
}

$det = $_SESSION['insc_detalles_plan'];
$monto = $_SESSION['insc_monto'] ?? ($det['precio'] ?? 0);

$mensaje = '';
$tipo = '';
$showForm = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && in_array($_POST['accion'], ['confirmar_pago','cancelar'])) {
    $estado = $_POST['accion'] === 'cancelar' ? 'cancelado' : 'pagado';
    $metodo = trim((string)($_POST['metodo_pago'] ?? ''));
    $fechaPago = trim((string)($_POST['fecha_pago'] ?? ''));

    $res = $ctrl->registrarPago([
        'metodo_pago' => $metodo,
        'fecha_pago' => $fechaPago,
        'estado' => $estado,
    ]);

    $mensaje = $res['mensaje'] ?? '';
    $tipo = !empty($res['ok']) ? 'exito' : 'error';
    $showForm = empty($res['ok']) ? true : false;

    if (!empty($res['ok'])) {
        // Limpiamos sesión para que no se repita
        $ctrl->reset();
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
  <title>Inscripción - Paso 3</title>
</head>
<body>
<main>
  <section class="contenido">
    <div class="panel-clientes">
      <div class="encabezado-panel">
        <h2>Paso 3: Método de pago</h2>
      </div>

      <?php if ($mensaje !== ''): ?>
        <div class="mensaje <?php echo htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <?php if ($showForm): ?>
        <form action="" method="POST" class="form-cliente">
          <div class="grid-formulario">
            <div class="grupo-input">
              <label>Plan</label>
              <input type="text" value="<?php echo htmlspecialchars($det['nombre_plan'] ?? ''); ?>" disabled>
            </div>
            <div class="grupo-input">
              <label>Vencimiento</label>
              <input type="text" value="<?php echo htmlspecialchars($det['fecha_vencimiento'] ?? ''); ?>" disabled>
            </div>
            <div class="grupo-input">
              <label>Monto (S/)</label>
              <input type="number" step="0.01" value="<?php echo htmlspecialchars((string)$monto); ?>" disabled>
            </div>

            <div class="grupo-input">
              <label>Método de pago *</label>
              <select name="metodo_pago" required>
                <option value="efectivo">Efectivo</option>
                <option value="tarjeta">Tarjeta</option>
                <option value="transferencia">Transferencia</option>
              </select>
            </div>

            <div class="grupo-input">
              <label>Fecha de pago *</label>
              <input type="date" name="fecha_pago" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
          </div>

          <div class="botones-cliente">
            <button type="submit" name="accion" value="cancelar" class="btn-secundario">Cancelar</button>
            <button type="submit" name="accion" value="confirmar_pago" class="btn-principal">Pagar y continuar</button>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </section>
</main>
</body>
</html>

