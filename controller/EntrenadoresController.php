<?php

require_once __DIR__ . '/../model/Entrenadores.php';

class EntrenadoresController
{
    public function listar(): array
    {
        $model = new Entrenadores();
        return $model->listar();
    }

    public function obtenerPorId(int $idEntrenador): ?array
    {
        $model = new Entrenadores();
        return $model->obtenerPorId($idEntrenador);
    }

    public function registrar(array $post): array
    {
        $validacion = $this->validarDatos($post);
        if (!$validacion['ok']) {
            return $validacion;
        }

        try {
            $model = new Entrenadores();
            $id = $model->registrar($validacion['datos']);

            return $id > 0
                ? ['ok' => true, 'mensaje' => 'Entrenador registrado correctamente']
                : ['ok' => false, 'mensaje' => 'No se pudo registrar el entrenador'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Error al procesar el registro'];
        }
    }

    public function actualizar(array $post): array
    {
        $idEntrenador = (int)($post['idEntrenador'] ?? 0);
        if ($idEntrenador <= 0) {
            return ['ok' => false, 'mensaje' => 'ID de entrenador no válido'];
        }

        $validacion = $this->validarDatos($post);
        if (!$validacion['ok']) {
            return $validacion;
        }

        try {
            $model = new Entrenadores();
            $ok = $model->actualizar($idEntrenador, $validacion['datos']);

            return $ok
                ? ['ok' => true, 'mensaje' => 'Entrenador actualizado correctamente']
                : ['ok' => false, 'mensaje' => 'No se realizaron cambios'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Error al actualizar'];
        }
    }

    public function eliminar(int $idEntrenador): array
    {
        if ($idEntrenador <= 0) {
            return ['ok' => false, 'mensaje' => 'ID no válido'];
        }

        try {
            $model = new Entrenadores();
            $ok = $model->eliminar($idEntrenador);

            return $ok
                ? ['ok' => true, 'mensaje' => 'Entrenador eliminado']
                : ['ok' => false, 'mensaje' => 'No se pudo eliminar'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Error al eliminar'];
        }
    }

    private function validarDatos(array $post): array
    {
        $nombres = trim($post['txtNombres'] ?? '');
        $apellidos = trim($post['txtApellidos'] ?? '');
        $especialidad = trim($post['txtEspecialidad'] ?? '');
        $telefono = trim($post['txtTelefono'] ?? '');
        $correo = trim($post['txtCorreo'] ?? '');
        $estado = trim($post['txtEstado'] ?? '');

        if ($nombres === '' || $apellidos === '') {
            return ['ok' => false, 'mensaje' => 'Nombres y Apellidos son obligatorios'];
        }

        $estadoPermitido = ['activo', 'inactivo'];
        if ($estado === '' || !in_array($estado, $estadoPermitido, true)) {
            $estado = 'activo';
        }

        return [
            'ok' => true,
            'datos' => [
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'especialidad' => $especialidad !== '' ? $especialidad : null,
                'telefono' => $telefono !== '' ? $telefono : null,
                'correo' => $correo !== '' ? $correo : null,
                'estado' => $estado,
            ]
        ];
    }
}


