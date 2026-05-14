<?php

require_once __DIR__ . '/../config/Database.php';

class Entrenadores
{
    private PDO $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function listar(): array
    {
        $sql = "SELECT * FROM entrenadores ORDER BY id_entrenador DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $idEntrenador): ?array
    {
        $sql = "SELECT * FROM entrenadores WHERE id_entrenador = :id_entrenador LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_entrenador' => $idEntrenador]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function registrar(array $datos): int
    {
        $sql = "INSERT INTO entrenadores (nombres, apellidos, especialidad, telefono, correo, estado)
                VALUES (:nombres, :apellidos, :especialidad, :telefono, :correo, :estado)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nombres' => $datos['nombres'],
            'apellidos' => $datos['apellidos'],
            'especialidad' => $datos['especialidad'],
            'telefono' => $datos['telefono'],
            'correo' => $datos['correo'],
            'estado' => $datos['estado'],
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function actualizar(int $idEntrenador, array $datos): bool
    {
        $sql = "UPDATE entrenadores SET
                    nombres = :nombres,
                    apellidos = :apellidos,
                    especialidad = :especialidad,
                    telefono = :telefono,
                    correo = :correo,
                    estado = :estado
                WHERE id_entrenador = :id_entrenador";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'nombres' => $datos['nombres'],
            'apellidos' => $datos['apellidos'],
            'especialidad' => $datos['especialidad'],
            'telefono' => $datos['telefono'],
            'correo' => $datos['correo'],
            'estado' => $datos['estado'],
            'id_entrenador' => $idEntrenador,
        ]);
    }

    public function eliminar(int $idEntrenador): bool
    {
        $sql = "DELETE FROM entrenadores WHERE id_entrenador = :id_entrenador";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id_entrenador' => $idEntrenador]);
    }
}

