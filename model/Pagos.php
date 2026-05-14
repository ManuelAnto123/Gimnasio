<?php

require_once __DIR__ . '/../config/Database.php';

class Pagos
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->conectar();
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

    public function obtenerPorId(int $idPago): ?array
    {
        $sql = "SELECT * FROM pagos WHERE id_pago = :id_pago LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_pago' => $idPago]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function listarConFiltros(array $filtros = []): array
    {
        $estado = trim((string)($filtros['estado'] ?? ''));
        $metodo = trim((string)($filtros['metodo_pago'] ?? ''));
        $q = trim((string)($filtros['q'] ?? ''));
        $fechaDesde = trim((string)($filtros['fecha_desde'] ?? ''));
        $fechaHasta = trim((string)($filtros['fecha_hasta'] ?? ''));

        $sql = "SELECT p.*, 
                       m.id_membresia,
                       c.nombres, c.apellidos,
                       pl.nombre_plan
                FROM pagos p
                INNER JOIN membresias m ON p.id_membresia = m.id_membresia
                INNER JOIN clientes c ON m.id_cliente = c.id_cliente
                INNER JOIN planes pl ON m.id_plan = pl.id_plan
                WHERE 1=1";

        // IMPORTANT: Use positional placeholders to avoid HY093.
        $values = [];

        if ($estado !== '') {
            $sql .= " AND p.estado = ?";
            $values[] = $estado;
        }

        if ($metodo !== '') {
            $sql .= " AND p.metodo_pago = ?";
            $values[] = $metodo;
        }

        if ($fechaDesde !== '') {
            $sql .= " AND p.fecha_pago >= ?";
            $values[] = $fechaDesde;
        }

        if ($fechaHasta !== '') {
            $sql .= " AND p.fecha_pago <= ?";
            $values[] = $fechaHasta;
        }

        if ($q !== '') {
            // Busca por nombre/apellido o id
            // :q appeared multiple times; with positional placeholders we repeat the value for each '?'
            $sql .= " AND (
                        c.nombres LIKE ? OR
                        c.apellidos LIKE ? OR
                        CONCAT(c.nombres,' ',c.apellidos) LIKE ? OR
                        CAST(p.id_pago AS CHAR) LIKE ? OR
                        CAST(m.id_membresia AS CHAR) LIKE ?
                     )";
            $like = '%' . $q . '%';
            // 5 placeholders -> add 5 values
            $values[] = $like;
            $values[] = $like;
            $values[] = $like;
            $values[] = $like;
            $values[] = $like;
        }

        $sql .= " ORDER BY p.fecha_pago DESC, p.id_pago DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function registrar(array $post): int
    {
        $sql = "INSERT INTO pagos (id_membresia, metodo_pago, monto, fecha_pago, estado)
                VALUES (:id_membresia, :metodo_pago, :monto, :fecha_pago, :estado)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_membresia' => (int)($post['id_membresia'] ?? 0),
            'metodo_pago' => (string)($post['metodo_pago'] ?? 'efectivo'),
            'monto' => (float)($post['monto'] ?? 0),
            'fecha_pago' => (string)($post['fecha_pago'] ?? ''),
            'estado' => (string)($post['estado'] ?? 'pendiente'),
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function actualizar(int $idPago, array $post): bool
    {
        $sql = "UPDATE pagos
                SET id_membresia = :id_membresia,
                    metodo_pago = :metodo_pago,
                    monto = :monto,
                    fecha_pago = :fecha_pago,
                    estado = :estado
                WHERE id_pago = :id_pago";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id_pago' => $idPago,
            'id_membresia' => (int)($post['id_membresia'] ?? 0),
            'metodo_pago' => (string)($post['metodo_pago'] ?? 'efectivo'),
            'monto' => (float)($post['monto'] ?? 0),
            'fecha_pago' => (string)($post['fecha_pago'] ?? ''),
            'estado' => (string)($post['estado'] ?? 'pendiente'),
        ]);
    }

    public function eliminar(int $idPago): bool
    {
        $sql = "DELETE FROM pagos WHERE id_pago = :id_pago";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id_pago' => $idPago]);
    }
}

