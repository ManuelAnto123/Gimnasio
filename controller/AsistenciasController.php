<?php

require_once __DIR__ . '/../model/Asistencias.php';
require_once __DIR__ . '/../model/Cliente.php';

class AsistenciasController
{
    public function listar(): array
    {
        $model = new Asistencias();
        return $model->listar();
    }

    public function listarMembresiasActivas(): array
    {
        $model = new Asistencias();
        return $model->listarMembresiasActivas();
    }

    public function obtenerPorId(int $idAsistencia): ?array
    {
        $model = new Asistencias();
        return $model->obtenerPorId($idAsistencia);
    }

    public function registrar(array $post): array
    {
        $validacion = $this->validarDatos($post);
        if (!$validacion['ok']) {
            return $validacion;
        }

        try {
            $model = new Asistencias();
            $id = $model->registrar($validacion['datos']);

            return $id > 0
                ? ['ok' => true, 'mensaje' => 'Asistencia registrada correctamente']
                : ['ok' => false, 'mensaje' => 'No se pudo registrar la asistencia'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Error al procesar el registro'];
        }
    }

    public function actualizar(array $post): array
    {
        $idAsistencia = (int)($post['idAsistencia'] ?? 0);
        if ($idAsistencia <= 0) {
            return ['ok' => false, 'mensaje' => 'ID de asistencia no válido'];
        }

        $validacion = $this->validarDatos($post);
        if (!$validacion['ok']) {
            return $validacion;
        }

        try {
            $model = new Asistencias();
            $ok = $model->actualizar($idAsistencia, $validacion['datos']);

            return $ok
                ? ['ok' => true, 'mensaje' => 'Asistencia actualizada correctamente']
                : ['ok' => false, 'mensaje' => 'No se realizaron cambios'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Error al actualizar'];
        }
    }

    public function eliminar(int $idAsistencia): array
    {
        if ($idAsistencia <= 0) {
            return ['ok' => false, 'mensaje' => 'ID no válido'];
        }

        try {
            $model = new Asistencias();
            $ok = $model->eliminar($idAsistencia);

            return $ok
                ? ['ok' => true, 'mensaje' => 'Asistencia eliminada']
                : ['ok' => false, 'mensaje' => 'No se pudo eliminar'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Error al eliminar'];
        }
    }

    private function validarDatos(array $post): array
    {
        $idMembresia = (int)($post['id_membresia'] ?? 0);
        $fecha = trim((string)($post['txtFecha'] ?? ''));
        $observaciones = trim((string)($post['txtObservaciones'] ?? ''));

        if ($idMembresia <= 0) {
            return ['ok' => false, 'mensaje' => 'Selecciona una membresía válida'];
        }

        if ($fecha === '') {
            return ['ok' => false, 'mensaje' => 'La fecha es obligatoria'];
        }

        if ($observaciones === '') {
            $observaciones = null;
        }

        return [
            'ok' => true,
            'datos' => [
                'id_membresia' => $idMembresia,
                'fecha' => $fecha,
                'observaciones' => $observaciones,
            ]
        ];
    }
}

