<?php
require_once dirname(__DIR__) . '/config/Database.php';

class MenbresiaController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = (new Database())->conectar(); // PDO
    }

    // Listar todas las membresías con nombres de clientes y planes
    public function listarTodo(): array
    {
        $sql = "SELECT m.*, c.nombres, c.apellidos, p.nombre_plan
                FROM membresias m
                INNER JOIN clientes c ON m.id_cliente = c.id_cliente
                INNER JOIN planes p ON m.id_plan = p.id_plan
                ORDER BY m.fecha_inicio DESC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Registrar una membresía calculando la fecha de fin automáticamente
    public function asignarMembresia($idCliente, $idPlan, $fechaInicio)
    {
        $idCliente = (int)$idCliente;
        $idPlan = (int)$idPlan;

        if ($idCliente <= 0 || $idPlan <= 0) {
            throw new InvalidArgumentException('id_cliente e id_plan deben ser números válidos');
        }

        $stmtPlan = $this->db->prepare("SELECT duracion_meses, precio FROM planes WHERE id_plan = ?");
        $stmtPlan->execute([$idPlan]);
        $resPlan = $stmtPlan->fetch();

        if (!$resPlan) {
            throw new RuntimeException('Plan no encontrado');
        }

        $duracionMeses = (int)($resPlan['duracion_meses'] ?? 0);
        $precioPlan = (float)($resPlan['precio'] ?? 0);

        if ($duracionMeses <= 0) {
            throw new RuntimeException('duracion_meses del plan inválida');
        }

        $meses = $duracionMeses;
        $costo = $precioPlan;


        $fecha = new DateTime($fechaInicio);
        $fecha->modify('+' . $meses . ' month');
        $fechaFin = $fecha->format('Y-m-d');

        $stmt = $this->db->prepare(
            "INSERT INTO membresias (id_cliente, id_plan, fecha_inicio, fecha_fin, estado, costo)
             VALUES (?, ?, ?, ?, 'pendiente', ?)"
        );

        return $stmt->execute([$idCliente, $idPlan, $fechaInicio, $fechaFin, $costo]);
    }

    // Cambiar estado (ej. de pendiente a activa al confirmar pago)
    public function actualizarEstado($idMembresia, $nuevoEstado)
    {
        $idMembresia = (int)$idMembresia;
        if ($idMembresia <= 0) {
            throw new InvalidArgumentException('id_membresia inválido');
        }

        $nuevoEstado = trim((string)$nuevoEstado);

        $stmt = $this->db->prepare("UPDATE membresias SET estado = ? WHERE id_membresia = ?");
        return $stmt->execute([$nuevoEstado, $idMembresia]);
    }
}

// Alias para compatibilidad: en el sistema a veces se usa MembresiaController
class_alias('MenbresiaController', 'MembresiaController');

