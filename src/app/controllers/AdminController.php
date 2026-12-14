<?php
require_once RAIZ . '/app/models/Cita.php';

class AdminController
{
    // Panel principal con el resumen
    public function panel(): void
    {
        requerirAdmin();

        vista('admin/panel', [
            'resumen' => Cita::resumen(),
        ]);
    }

    // Lista de citas con filtros por fecha y estado (RF-10)
    public function citas(): void
    {
        requerirAdmin();

        $fecha  = $_GET['fecha'] ?? '';
        $estado = $_GET['estado'] ?? '';

        // Se descartan filtros con valores no válidos
        if ($fecha !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            $fecha = '';
        }
        if (!in_array($estado, ['pendiente', 'confirmada', 'cancelada'], true)) {
            $estado = '';
        }

        $aviso = $_SESSION['aviso'] ?? '';
        unset($_SESSION['aviso']);

        vista('admin/citas', [
            'citas'  => Cita::todas($fecha, $estado),
            'fecha'  => $fecha,
            'estado' => $estado,
            'aviso'  => $aviso,
        ]);
    }

    // Confirmar o cancelar una cita
    public function cambiarEstado(): void
    {
        requerirAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id    = (int) ($_POST['id'] ?? 0);
            $nuevo = $_POST['estado'] ?? '';

            $ok = Cita::cambiarEstado($id, $nuevo);
            $_SESSION['aviso'] = $ok
                ? 'La cita fue actualizada.'
                : 'No se pudo actualizar la cita.';
        }

        // Vuelve a la lista con los mismos filtros
        $volver = 'admin_citas';
        if (!empty($_POST['fecha'])) {
            $volver .= '&fecha=' . urlencode($_POST['fecha']);
        }
        if (!empty($_POST['filtro_estado'])) {
            $volver .= '&estado=' . urlencode($_POST['filtro_estado']);
        }
        redirigir($volver);
    }
}