<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/PlanController.php';

AuthController::verificarSesion();
$planCtrl = new PlanController();

// Procesar registro de nuevo plan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'registrar') {
    $planCtrl->registrar($_POST);
    header("Location: planes_admin.php");
}

$planes = $planCtrl->listar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <title>Configuración de Planes - Gym</title>
</head>
<body>
    <?php include 'header_nav.php'; // Usa el header que ya adaptamos ?>
    <main>
        <?php include 'menu_vertical.php'; ?>
        <section class="contenido">
            <div class="panel-clientes">
                <h2>Configuración de Planes Tarifarios</h2>
                <form action="" method="POST" class="form-cliente">
                    <input type="hidden" name="accion" value="registrar">
                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Nombre del Plan</label>
                            <input type="text" name="txtNombre" placeholder="Ej: Plan Black" required>
                        </div>
                        <div class="grupo-input">
                            <label>Precio (S/)</label>
                            <input type="number" step="0.01" name="txtPrecio" required>
                        </div>
                        <div class="grupo-input">
                            <label>Meses de Duración</label>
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
                    <div class="grupo-input" style="width: 100%; margin-top: 10px;">
                        <label>Descripción</label>
                        <textarea name="txtDescripcion" rows="2" style="width: 100%;"></textarea>
                    </div>
                    <button type="submit" class="btn-principal">Crear Plan</button>
                </form>

                <div class="separador"></div>

                <table border="1" style="width:100%; background: white; text-align:center;">
                    <thead>
                        <tr style="background: #4b2591; color: white;">
                            <th>Plan</th>
                            <th>Tipo</th>
                            <th>Duración</th>
                            <th>Precio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($planes as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['nombre_plan']); ?></td>
                            <td><?php echo strtoupper($p['tipo']); ?></td>
                            <td><?php echo $p['duracion_meses']; ?> Mes(es)</td>
                            <td>S/ <?php echo number_format($p['precio'], 2); ?></td>
                            <td><button class="btn-eliminar">Eliminar</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>