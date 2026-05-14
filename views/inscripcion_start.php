<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../controller/InscripcionController.php';
$ctrl = new InscripcionController();

$id_plan = (int)($_GET['id_plan'] ?? 0);
if ($id_plan <= 0) {
    header('Location: Pagina.php');
    exit;
}

$ctrl->iniciar($id_plan);

header('Location: inscripcion_paso1.php');
exit;

