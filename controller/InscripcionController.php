<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/ClienteController.php';
require_once __DIR__ . '/MenbresiaController.php';
require_once __DIR__ . '/PagosController.php';
require_once __DIR__ . '/PlanController.php';

class InscripcionController
{

    private ClienteController $clienteCtrl;
    private MenbresiaController $memCtrl;
    private PagosController $pagosCtrl;
    private PlanController $planCtrl;

    public function __construct()
    {
        $this->clienteCtrl = new ClienteController();
        $this->memCtrl = new MenbresiaController();
        $this->pagosCtrl = new PagosController();
        $this->planCtrl = new PlanController();
    }

    public function iniciar(int $id_plan): void
    {
        $id_plan = (int)$id_plan;
        if ($id_plan <= 0) {
            throw new InvalidArgumentException('id_plan inválido');
        }

        // Guardamos plan en sesión (solo id; el resto lo recalculamos)
        $_SESSION['insc_id_plan'] = $id_plan;

        // Reset de pasos anteriores
        unset(
            $_SESSION['insc_id_cliente'],
            $_SESSION['insc_id_membresia'],
            $_SESSION['insc_fecha_inicio'],
            $_SESSION['insc_detalles_plan'],
            $_SESSION['insc_monto']
        );
    }

    public function obtenerPlanDetalle(int $id_plan): ?array
    {
        // PlanController no trae obtenerPorId, entonces calculamos con listar()
        $planes = $this->planCtrl->listar();
        foreach ($planes as $p) {
            if ((int)($p['id_plan'] ?? 0) === (int)$id_plan) {
                return $p;
            }
        }
        return null;
    }

    public function registrarCliente(array $post): array
    {
        // El ClienteController ya valida txtNombre/txtApellido/txtDni/txtTelefono/txtCorreo
        $res = $this->clienteCtrl->registrar($post);
        if (!empty($res['ok'])) {
            // ClienteController no retorna id_cliente; pero el model registra y se desconoce id.
            // Para mantener compatibilidad, volvemos a buscar por DNI.
            $dni = trim((string)($post['txtDni'] ?? ''));
            if ($dni === '') {
                return ['ok' => false, 'mensaje' => 'DNI inválido'];
            }

            // Buscamos cliente por DNI usando el modelo directamente
            require_once __DIR__ . '/../model/Cliente.php';
            $cliModel = new Cliente();
            // dniExiste no nos da id, entonces listamos y filtramos.
            // (Se mantiene simple y compatible con el modelo actual.)
            $clientes = $cliModel->listar();
            $idCliente = null;
            foreach ($clientes as $c) {
                if ((string)($c['dni'] ?? '') === $dni) {
                    $idCliente = (int)($c['id_cliente'] ?? 0);
                    break;
                }
            }

            if (!$idCliente) {
                return ['ok' => false, 'mensaje' => 'No se pudo obtener el cliente registrado'];
            }

            $_SESSION['insc_id_cliente'] = $idCliente;
            return ['ok' => true, 'mensaje' => 'Cliente registrado correctamente'];
        }

        return ['ok' => false, 'mensaje' => $res['mensaje'] ?? 'Error al registrar cliente'];
    }

    public function asignarMembresia(array $post): array
    {
        $idPlan = (int)($_SESSION['insc_id_plan'] ?? 0);
        $idCliente = (int)($_SESSION['insc_id_cliente'] ?? 0);

        $fechaInicio = trim((string)($post['fecha_inicio'] ?? ''));
        if ($fechaInicio === '') {
            $fechaInicio = date('Y-m-d');
        }

        if ($idPlan <= 0) {
            return ['ok' => false, 'mensaje' => 'Plan no definido'];
        }
        if ($idCliente <= 0) {
            return ['ok' => false, 'mensaje' => 'Cliente no definido'];
        }

        try {
            $ok = $this->memCtrl->asignarMembresia($idCliente, $idPlan, $fechaInicio);
            if (!$ok) {
                return ['ok' => false, 'mensaje' => 'No se pudo crear la membresía'];
            }

            // Para obtener id_membresia necesitamos buscar la membresía más reciente del cliente
            require_once __DIR__ . '/../config/Database.php';
            $db = (new Database())->conectar();
            $stmt = $db->prepare("SELECT id_membresia FROM membresias WHERE id_cliente = ? ORDER BY id_membresia DESC LIMIT 1");

            $stmt->execute([$idCliente]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $idMembresia = (int)($row['id_membresia'] ?? 0);

            if ($idMembresia <= 0) {
                return ['ok' => false, 'mensaje' => 'Membresía creada pero no se pudo obtener su ID'];
            }

            $_SESSION['insc_id_membresia'] = $idMembresia;
            $_SESSION['insc_fecha_inicio'] = $fechaInicio;

            // Detalles y monto para el paso 3
            $plan = $this->obtenerPlanDetalle($idPlan);
            $durMeses = (int)($plan['duracion_meses'] ?? 0);
            $precioPlan = (float)($plan['precio'] ?? 0);

            $venc = $fechaInicio;
            if ($durMeses > 0) {
                $d = new DateTime($fechaInicio);
                $d->modify('+' . $durMeses . ' month');
                $venc = $d->format('Y-m-d');
            }

            $_SESSION['insc_detalles_plan'] = [
                'nombre_plan' => $plan['nombre_plan'] ?? 'Plan',
                'duracion_meses' => $durMeses,
                'precio' => $precioPlan,
                'fecha_vencimiento' => $venc,
            ];
            $_SESSION['insc_monto'] = $precioPlan;

            return ['ok' => true, 'mensaje' => 'Membresía creada correctamente'];
        } catch (Throwable $e) {
            return ['ok' => false, 'mensaje' => $e->getMessage()];
        }
    }

    public function registrarPago(array $post): array
    {
        $idMembresia = (int)($_SESSION['insc_id_membresia'] ?? 0);
        $monto = (float)($_SESSION['insc_monto'] ?? 0);

        $metodo = trim((string)($post['metodo_pago'] ?? ''));
        $estado = trim((string)($post['estado'] ?? 'pagado'));

        if ($idMembresia <= 0) {
            return ['ok' => false, 'mensaje' => 'Membresía no definida'];
        }
        if ($monto <= 0) {
            return ['ok' => false, 'mensaje' => 'Monto inválido'];
        }
        if ($estado === '') {
            $estado = 'pagado';
        }

        // Fecha de pago
        $fechaPago = trim((string)($post['fecha_pago'] ?? ''));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaPago)) {
            $fechaPago = date('Y-m-d');
        }

        // Si el usuario cancela, también guardamos el pago con estado cancelado
        $res = $this->pagosCtrl->registrar([
            'id_membresia' => $idMembresia,
            'metodo_pago' => $metodo,
            'monto' => $monto,
            'fecha_pago' => $fechaPago,
            'estado' => $estado,
        ]);

        if (!empty($res['ok'])) {
            // Actualizamos estado en membresías si quieres reflejar cancelado/pagado.
            // Tu controlador MenbresiaController permite cualquier string, así que lo pasamos.
            try {
                $this->memCtrl->actualizarEstado($idMembresia, $estado === 'pagado' ? 'activa' : $estado);
            } catch (Throwable $e) {
                // no bloqueamos
            }

            return [
                'ok' => true,
                'mensaje' => 'Felicidades ya formas parte de esta familia del GYM'
            ];
        }

        return ['ok' => false, 'mensaje' => $res['mensaje'] ?? 'Error al registrar pago'];
    }

    public function reset(): void
    {
        unset(
            $_SESSION['insc_id_plan'],
            $_SESSION['insc_id_cliente'],
            $_SESSION['insc_id_membresia'],
            $_SESSION['insc_fecha_inicio'],
            $_SESSION['insc_detalles_plan'],
            $_SESSION['insc_monto']
        );
    }
}

