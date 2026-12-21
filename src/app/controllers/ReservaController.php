<?php
require_once RAIZ . '/app/models/Servicio.php';
require_once RAIZ . '/app/models/Horario.php';
require_once RAIZ . '/app/models/Cita.php';

class ReservaController
{
    private const DIAS_MAX = 14; // hasta cuántos días adelante se puede reservar

    // CU-04 y CU-05 (paso 1): elegir servicio y fecha, ver horarios libres
    public function reservar(): void
    {
        requerirLogin();

        $servicios  = Servicio::listarActivos();
        $servicioId = (int) ($_GET['servicio'] ?? 0);
        $fecha      = $_GET['fecha'] ?? '';
        $horas      = [];
        $buscado    = false;

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        if ($servicioId && $fecha !== '') {
            if (!Servicio::buscarActivo($servicioId) || !$this->fechaValida($fecha)) {
                $error = 'Elige un servicio y una fecha válidos (hasta ' . self::DIAS_MAX . ' días).';
            } else {
                $buscado = true;
                $horas   = Horario::disponibles($fecha);
            }
        }

        vista('reservas/formulario', [
            'servicios'  => $servicios,
            'servicioId' => $servicioId,
            'fecha'      => $fecha,
            'horas'      => $horas,
            'buscado'    => $buscado,
            'error'      => $error,
            'min'        => date('Y-m-d'),
            'max'        => date('Y-m-d', strtotime('+' . self::DIAS_MAX . ' days')),
        ]);
    }

    // CU-05 (paso final): confirmar la reserva
    public function confirmar(): void
    {
        requerirLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirigir('reservar');
        }

        $servicioId = (int) ($_POST['servicio'] ?? 0);
        $fecha      = $_POST['fecha'] ?? '';
        $hora       = $_POST['hora'] ?? '';
        $volver     = "index.php?ruta=reservar&servicio=$servicioId&fecha=" . urlencode($fecha);

        $valida = Servicio::buscarActivo($servicioId)
            && $this->fechaValida($fecha)
            && in_array($hora, Horario::disponibles($fecha), true);

        // Se verifica otra vez antes de guardar (flujo alterno 5a)
        if (!$valida || !Cita::crear(usuarioActual()['id'], $servicioId, $fecha, $hora . ':00')) {
            $_SESSION['error'] = 'Horario no disponible. Elige otro.';
            header("Location: $volver");
            exit;
        }

        $_SESSION['aviso'] = 'Tu cita quedó registrada con estado Pendiente.';
        redirigir('mis_citas');
    }

    public function mis_citas(): void
    {
        requerirLogin();

        $aviso = $_SESSION['aviso'] ?? '';
        unset($_SESSION['aviso']);

        vista('reservas/mis_citas', [
            'citas' => Cita::delUsuario(usuarioActual()['id']),
            'aviso' => $aviso,
        ]);
    }

    // CU-07: cancelar una cita propia
    public function cancelar(): void
    {
        requerirLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ok = Cita::cancelar((int) ($_POST['id'] ?? 0), usuarioActual()['id']);
            $_SESSION['aviso'] = $ok
                ? 'La cita fue cancelada y el horario quedó libre.'
                : 'No se pudo cancelar la cita.';
        }
        redirigir('mis_citas');
    }

    // CU-06: reprogramar una cita pendiente (nueva fecha y horario)
    public function reprogramar(): void
    {
        requerirLogin();
        $usuarioId = usuarioActual()['id'];

        // Paso final: guardar la nueva fecha y hora
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id    = (int) ($_POST['id'] ?? 0);
            $fecha = $_POST['fecha'] ?? '';
            $hora  = $_POST['hora'] ?? '';
            $volver = "index.php?ruta=reprogramar&id=$id&fecha=" . urlencode($fecha);

            $cita = Cita::buscarPropia($id, $usuarioId);
            $valida = $cita
                && $cita['estado'] === 'pendiente'
                && $this->fechaValida($fecha)
                && in_array($hora, Horario::disponibles($fecha), true);

            if (!$valida || !Cita::reprogramar($id, $usuarioId, $fecha, $hora . ':00')) {
                $_SESSION['error'] = 'Horario no disponible. Elige otro.';
                header("Location: $volver");
                exit;
            }

            $_SESSION['aviso'] = 'Tu cita fue reprogramada.';
            redirigir('mis_citas');
        }

        // Paso 1: mostrar la cita y los horarios libres de la fecha elegida
        $id   = (int) ($_GET['id'] ?? 0);
        $cita = Cita::buscarPropia($id, $usuarioId);

        if (!$cita || $cita['estado'] !== 'pendiente') {
            $_SESSION['aviso'] = 'Esa cita no se puede reprogramar.';
            redirigir('mis_citas');
        }

        $fecha   = $_GET['fecha'] ?? '';
        $horas   = [];
        $buscado = false;

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        if ($fecha !== '') {
            if (!$this->fechaValida($fecha)) {
                $error = 'Elige una fecha válida (hasta ' . self::DIAS_MAX . ' días).';
            } else {
                $buscado = true;
                $horas   = Horario::disponibles($fecha);
            }
        }

        vista('reservas/reprogramar', [
            'cita'    => $cita,
            'fecha'   => $fecha,
            'horas'   => $horas,
            'buscado' => $buscado,
            'error'   => $error,
            'min'     => date('Y-m-d'),
            'max'     => date('Y-m-d', strtotime('+' . self::DIAS_MAX . ' days')),
        ]);
    }

    private function fechaValida(string $fecha): bool
    {
        $d = DateTime::createFromFormat('!Y-m-d', $fecha);
        if (!$d || $d->format('Y-m-d') !== $fecha) {
            return false;
        }
        $hoy = new DateTime('today');
        $max = (new DateTime('today'))->modify('+' . self::DIAS_MAX . ' days');
        return $d >= $hoy && $d <= $max;
    }
}