<?php
require_once dirname(__DIR__) . '/config/Database.php';

class PlanController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = (new Database())->conectar();
    }

    public function listar(): array
    {
        $sql = "SELECT * FROM planes ORDER BY precio ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Registrar un nuevo plan (desde el panel administrativo)
    public function registrar(array $datos)
    {
        $nombre = trim((string)($datos['txtNombre'] ?? ''));
        $desc = trim((string)($datos['txtDescripcion'] ?? ''));
        $precio = (float)($datos['txtPrecio'] ?? 0);
        $duracion = (int)($datos['txtDuracion'] ?? 0);
        $tipo = trim((string)($datos['txtTipo'] ?? ''));

        if ($nombre === '' || $precio <= 0 || $duracion <= 0 || $tipo === '') {
            throw new InvalidArgumentException('Datos de plan inválidos');
        }

        $stmt = $this->db->prepare(
            "INSERT INTO planes (nombre_plan, descripcion, precio, duracion_meses, tipo)
             VALUES (?, ?, ?, ?, ?)"
        );

        return $stmt->execute([$nombre, $desc, $precio, $duracion, $tipo]);
    }
}

