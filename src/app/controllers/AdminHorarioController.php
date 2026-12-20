<?php
require_once RAIZ . '/app/models/Horario.php';

class AdminHorarioController
{
    private const DIAS = [
        1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves',
        5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo',
    ];

    // Bloques de atención agrupados por día de la semana
    public function index(): void
    {
        requerirAdmin();

        $porDia = [];
        foreach (self::DIAS as $n => $nombre) {
            $porDia[$n] = [];
        }
        foreach (Horario::todos() as $h) {
            $porDia[(int) $h['dia_semana']][] = $h;
        }

        $aviso = $_SESSION['aviso'] ?? '';
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['aviso'], $_SESSION['error']);

        vista('admin/horarios', [
            'dias'  => self::DIAS,
            'porDia' => $porDia,
            'aviso' => $aviso,
            'error' => $error,
        ]);
    }

    // Agrega un bloque nuevo a un día
    public function agregar(): void
    {
        requerirAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dia  = (int) ($_POST['dia'] ?? 0);
            $hora = trim($_POST['hora'] ?? '');

            if (!isset(self::DIAS[$dia])) {
                $_SESSION['error'] = 'Elige un día válido.';
            } elseif (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $hora)) {
                $_SESSION['error'] = 'Ingresa una hora válida, por ejemplo 15:30.';
            } elseif (!Horario::agregar($dia, $hora)) {
                $_SESSION['error'] = 'Ese bloque ya existe para ' . self::DIAS[$dia] . '.';
            } else {
                $_SESSION['aviso'] = "Se agregó el bloque de las $hora para " . self::DIAS[$dia] . '.';
            }
        }
        redirigir('admin_horarios');
    }

    // Activa o desactiva un bloque (no se borra)
    public function cambiarEstado(): void
    {
        requerirAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id     = (int) ($_POST['id'] ?? 0);
            $activo = ($_POST['activo'] ?? '') === '1';

            if (Horario::buscar($id)) {
                Horario::cambiarActivo($id, $activo);
                $_SESSION['aviso'] = $activo
                    ? 'El bloque fue activado.'
                    : 'El bloque fue desactivado y ya no se ofrece para reservar.';
            }
        }
        redirigir('admin_horarios');
    }
}