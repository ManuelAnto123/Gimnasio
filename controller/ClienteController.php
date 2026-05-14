<?php

require_once __DIR__ . '/../model/Cliente.php';

class ClienteController
{
    public function listar(): array
    {
        $clienteModel = new Cliente();
        return $clienteModel->listar();
    }

    public function obtenerPorId(int $idCliente): ?array
    {
        $clienteModel = new Cliente();
        return $clienteModel->obtenerPorId($idCliente);
    }

    public function registrar(array $post): array
    {
        $validacion = $this->validarDatos($post);

        if (!$validacion['ok']) {
            return $validacion;
        }

        try {
            $clienteModel = new Cliente();

            // Validación de DNI único (Campo UNIQUE en tu tabla)
            if ($clienteModel->dniExiste($validacion['datos']['dni'])) {
                return [
                    'ok' => false,
                    'mensaje' => 'El DNI ya está registrado'
                ];
            }

            $idCliente = $clienteModel->registrar($validacion['datos']);

            if ($idCliente > 0) {
                return [
                    'ok' => true,
                    'mensaje' => 'Cliente registrado correctamente'
                ];
            }

            return ['ok' => false, 'mensaje' => 'No se pudo registrar el cliente'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Error al procesar el registro'];
        }
    }

    public function actualizar(array $post): array
    {
        $idCliente = (int)($post['idCliente'] ?? 0);

        if ($idCliente <= 0) {
            return ['ok' => false, 'mensaje' => 'ID de cliente no válido'];
        }

        $validacion = $this->validarDatos($post);

        if (!$validacion['ok']) {
            return $validacion;
        }

        try {
            $clienteModel = new Cliente();

            // Verificar que el DNI no lo tenga otro cliente
            if ($clienteModel->dniExiste($validacion['datos']['dni'], $idCliente)) {
                return [
                    'ok' => false,
                    'mensaje' => 'El DNI ya pertenece a otro cliente'
                ];
            }

            $actualizado = $clienteModel->actualizar($idCliente, $validacion['datos']);

            if ($actualizado) {
                return ['ok' => true, 'mensaje' => 'Cliente actualizado correctamente'];
            }

            return ['ok' => false, 'mensaje' => 'No se realizaron cambios'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Error al actualizar'];
        }
    }

    public function eliminar(int $idCliente): array
    {
        if ($idCliente <= 0) {
            return ['ok' => false, 'mensaje' => 'ID no válido'];
        }

        try {
            $clienteModel = new Cliente();
            if ($clienteModel->eliminar($idCliente)) {
                return ['ok' => true, 'mensaje' => 'Cliente eliminado'];
            }
            return ['ok' => false, 'mensaje' => 'No se pudo eliminar'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'El cliente tiene datos relacionados'];
        }
    }

    private function validarDatos(array $post): array
    {
        // Limpieza de datos recibidos del formulario
        $nombre    = trim($post['txtNombre'] ?? '');
        $apellido  = trim($post['txtApellido'] ?? '');
        $dni       = trim($post['txtDni'] ?? '');
        $telefono  = trim($post['txtTelefono'] ?? '');
        $correo    = trim($post['txtCorreo'] ?? '');

        // Validación de campos NOT NULL según tu tabla
        if ($nombre === '' || $apellido === '' || $dni === '') {
            return [
                'ok' => false,
                'mensaje' => 'Nombres, Apellidos y DNI son obligatorios'
            ];
        }

        // Validaciones de longitud basadas en tu estructura VARCHAR
        if (strlen($dni) > 15) {
            return ['ok' => false, 'mensaje' => 'El DNI es demasiado largo (máx 15)'];
        }

        return [
            'ok' => true,
            'datos' => [
                'nombres'    => $nombre,
                'apellidos'  => $apellido,
                'dni'        => $dni,
                'telefono'   => $telefono !== '' ? $telefono : null,
                'correo'     => $correo !== '' ? $correo : null
            ]
        ];
    }
}