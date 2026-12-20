<?php
require_once RAIZ . '/app/models/Reporte.php';

class AdminReporteController
{
    private const MAX_DIAS = 366; // rango máximo de un reporte

    // Pantalla del reporte con filtro por rango de fechas
    public function index(): void
    {
        requerirAdmin();
        [$desde, $hasta, $error] = $this->rango();

        $estados = ['pendiente' => 0, 'confirmada' => 0, 'cancelada' => 0];
        $servicios = [];

        if (!$error) {
            $estados   = Reporte::porEstado($desde, $hasta);
            $servicios = Reporte::porServicio($desde, $hasta);
        }

        vista('admin/reportes', [
            'desde'     => $desde,
            'hasta'     => $hasta,
            'error'     => $error,
            'estados'   => $estados,
            'total'     => array_sum($estados),
            'servicios' => $servicios,
            'ingresos'  => array_sum(array_column($servicios, 'ingresos')),
        ]);
    }

    // Descarga el detalle del rango en CSV (se abre en Excel)
    public function csv(): void
    {
        requerirAdmin();
        [$desde, $hasta, $error] = $this->rango();

        if ($error) {
            $_SESSION['aviso'] = $error;
            redirigir('admin_reportes');
        }

        header('Content-Type: text/csv; charset=UTF-8');
        header("Content-Disposition: attachment; filename=\"reporte_citas_{$desde}_a_{$hasta}.csv\"");

        $salida = fopen('php://output', 'w');
        fwrite($salida, "\xEF\xBB\xBF"); // para que Excel respete las tildes
        fputcsv($salida, ['Fecha', 'Hora', 'Cliente', 'Teléfono', 'Servicio', 'Precio', 'Estado'], ';');

        foreach (Reporte::detalle($desde, $hasta) as $c) {
            fputcsv($salida, [
                date('d/m/Y', strtotime($c['fecha'])),
                $c['hora'],
                $this->seguro($c['cliente']),
                $this->seguro((string) $c['telefono']),
                $this->seguro($c['servicio']),
                number_format((float) $c['precio'], 2, '.', ''),
                ucfirst($c['estado']),
            ], ';');
        }
        fclose($salida);
        exit;
    }

    // Lee y valida el rango; por defecto, el mes actual
    private function rango(): array
    {
        $desde = $_GET['desde'] ?? date('Y-m-01');
        $hasta = $_GET['hasta'] ?? date('Y-m-t');

        if (!$this->fechaValida($desde) || !$this->fechaValida($hasta)) {
            return [date('Y-m-01'), date('Y-m-t'), 'Las fechas no son válidas.'];
        }
        if ($desde > $hasta) {
            return [$desde, $hasta, 'La fecha "desde" no puede ser posterior a "hasta".'];
        }
        $dias = (strtotime($hasta) - strtotime($desde)) / 86400;
        if ($dias > self::MAX_DIAS) {
            return [$desde, $hasta, 'El rango máximo es de ' . self::MAX_DIAS . ' días.'];
        }
        return [$desde, $hasta, ''];
    }

    private function fechaValida(string $fecha): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $fecha);
        return $d && $d->format('Y-m-d') === $fecha;
    }

    // Evita que un texto que empiece con = + - @ se ejecute como fórmula en Excel
    private function seguro(string $texto): string
    {
        return preg_match('/^[=+\-@\t\r]/', $texto) ? "'" . $texto : $texto;
    }
}