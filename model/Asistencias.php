<?php

require_once __DIR__ . '/../config/Database.php';

class Asistencias
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->conectar();
    }

    public function listar(): array
    {
        // Traemos datos de membresía (para mostrar id_membresia y cliente si se requiere)
        $sql = "SELECT a.*, m.id_cliente, m.id_plan,
                       c.nombres, c.apellidos
                FROM asistencias a
                INNER JOIN membresias m ON a.id_membresia = m.id_membresia
                INNER JOIN clientes c ON m.id_cliente = c.id_cliente
                ORDER BY a.fecha DESC, a.id_asistencia DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarMembresiasActivas(): array
    {
        $sql = "SELECT m.id_membresia, c.nombres, c.apellidos
                FROM membresias m
                INNER JOIN clientes c ON m.id_cliente = c.id_cliente
                ORDER BY m.fecha_inicio DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $idAsistencia): ?array
    {
        $sql = "SELECT * FROM asistencias WHERE id_asistencia = :id_asistencia LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_asistencia' => $idAsistencia]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function registrar(array $datos): int
    {
        $sql = "INSERT INTO asistencias (id_membresia, fecha, observaciones)
                VALUES (:id_membresia, :fecha, :observaciones)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_membresia' => $datos['id_membresia'],
            'fecha' => $datos['fecha'],
            'observaciones' => $datos['observaciones'],
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function actualizar(int $idAsistencia, array $datos): bool
    {
        $sql = "UPDATE asistencias
                SET id_membresia = :id_membresia,
                    fecha = :fecha,
                    observaciones = :observaciones
                WHERE id_asistencia = :id_asistencia";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id_membresia' => $datos['id_membresia'],
            'fecha' => $datos['fecha'],
            'observaciones' => $datos['observaciones'],
            'id_asistencia' => $idAsistencia,
        ]);
    }

    public function eliminar(int $idAsistencia): bool
    {
        $sql = "DELETE FROM asistencias WHERE id_asistencia = :id_asistencia";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id_asistencia' => $idAsistencia]);
    }
}

