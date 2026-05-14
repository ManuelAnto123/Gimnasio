<?php

require_once __DIR__ . '/../model/Pagos.php';
require_once __DIR__ . '/../model/Cliente.php';

class PagosController
{
    private Pagos $pagos;

    public function __construct()
    {
        $this->pagos = new Pagos();
    }

    public function listar(array $filtros = []): array
    {
        return $this->pagos->listarConFiltros($filtros);
    }

    public function listarMembresiasActivas(): array
    {
        return $this->pagos->listarMembresiasActivas();
    }

    public function obtenerPorId(int $idPago): ?array
    {
        return $this->pagos->obtenerPorId($idPago);
    }

    public function registrar(array $post): array
    {
        $valid = $this->validar($post);
        if (!$valid['ok']) {
            return $valid;
        }

        try {
            $id = $this->pagos->registrar($valid['datos']);
            return $id > 0
                ? ['ok' => true, 'mensaje' => 'Pago registrado correctamente']
                : ['ok' => false, 'mensaje' => 'No se pudo registrar el pago'];
        } catch (Throwable $e) {
            return ['ok' => false, 'mensaje' => 'Error al registrar el pago'];
        }
    }

    public function actualizar(array $post): array
    {
        $idPago = (int)($post['id_pago'] ?? 0);
        if ($idPago <= 0) {
            return ['ok' => false, 'mensaje' => 'ID de pago inválido'];
        }

        $valid = $this->validar($post);
        if (!$valid['ok']) {
            return $valid;
        }

        try {
            $ok = $this->pagos->actualizar($idPago, $valid['datos']);
            return $ok
                ? ['ok' => true, 'mensaje' => 'Pago actualizado correctamente']
                : ['ok' => false, 'mensaje' => 'No se realizaron cambios'];
        } catch (Throwable $e) {
            return ['ok' => false, 'mensaje' => 'Error al actualizar el pago'];
        }
    }

    public function eliminar(int $idPago): array
    {
        if ($idPago <= 0) {
            return ['ok' => false, 'mensaje' => 'ID de pago inválido'];
        }

        try {
            $ok = $this->pagos->eliminar($idPago);
            return $ok
                ? ['ok' => true, 'mensaje' => 'Pago eliminado']
                : ['ok' => false, 'mensaje' => 'No se pudo eliminar el pago'];
        } catch (Throwable $e) {
            return ['ok' => false, 'mensaje' => 'Error al eliminar el pago'];
        }
    }

    private function validar(array $post): array
    {
        $idMembresia = (int)($post['id_membresia'] ?? 0);
        $metodoPago = trim((string)($post['metodo_pago'] ?? ''));
        $monto = (float)($post['monto'] ?? 0);
        $fechaPago = trim((string)($post['fecha_pago'] ?? ''));
        $estado = trim((string)($post['estado'] ?? 'pendiente'));

        if ($idMembresia <= 0) {
            return ['ok' => false, 'mensaje' => 'Selecciona una membresía válida'];
        }

        $metodosValidos = ['efectivo', 'tarjeta', 'transferencia'];
        if (!in_array($metodoPago, $metodosValidos, true)) {
            return ['ok' => false, 'mensaje' => 'Método de pago inválido'];
        }

        if ($monto <= 0) {
            return ['ok' => false, 'mensaje' => 'El monto debe ser mayor a 0'];
        }

        if ($fechaPago === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaPago)) {
            return ['ok' => false, 'mensaje' => 'Fecha de pago inválida'];
        }

        $estadosValidos = ['pagado', 'pendiente', 'cancelado'];
        if (!in_array($estado, $estadosValidos, true)) {
            return ['ok' => false, 'mensaje' => 'Estado inválido'];
        }

        return [
            'ok' => true,
            'datos' => [
                'id_membresia' => $idMembresia,
                'metodo_pago' => $metodoPago,
                'monto' => $monto,
                'fecha_pago' => $fechaPago,
                'estado' => $estado,
            ],
        ];
    }
}

