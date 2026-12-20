<?php
class Reporte
{
    // Cantidad de citas por estado dentro del rango
    public static function porEstado(string $desde, string $hasta): array
    {
        $st = conectar()->prepare(
            'SELECT estado, COUNT(*) AS total
             FROM citas
             WHERE fecha BETWEEN ? AND ?
             GROUP BY estado'
        );
        $st->execute([$desde, $hasta]);

        $res = ['pendiente' => 0, 'confirmada' => 0, 'cancelada' => 0];
        foreach ($st->fetchAll() as $fila) {
            $res[$fila['estado']] = (int) $fila['total'];
        }
        return $res;
    }

    // Resumen por servicio. Los ingresos estimados cuentan solo citas confirmadas.
    public static function porServicio(string $desde, string $hasta): array
    {
        $st = conectar()->prepare(
            'SELECT s.nombre,
                    COUNT(*) AS total,
                    SUM(c.estado = "pendiente")  AS pendientes,
                    SUM(c.estado = "confirmada") AS confirmadas,
                    SUM(c.estado = "cancelada")  AS canceladas,
                    SUM(IF(c.estado = "confirmada", s.precio, 0)) AS ingresos
             FROM citas c
             JOIN servicios s ON s.id = c.servicio_id
             WHERE c.fecha BETWEEN ? AND ?
             GROUP BY s.id, s.nombre
             ORDER BY total DESC, s.nombre'
        );
        $st->execute([$desde, $hasta]);
        return $st->fetchAll();
    }

    // Detalle de cada cita, para la descarga en CSV
    public static function detalle(string $desde, string $hasta): array
    {
        $st = conectar()->prepare(
            'SELECT c.fecha, TIME_FORMAT(c.hora, "%H:%i") AS hora,
                    CONCAT(u.nombres, " ", u.apellidos) AS cliente, u.telefono,
                    s.nombre AS servicio, s.precio, c.estado
             FROM citas c
             JOIN servicios s ON s.id = c.servicio_id
             JOIN usuarios u ON u.id = c.usuario_id
             WHERE c.fecha BETWEEN ? AND ?
             ORDER BY c.fecha, c.hora'
        );
        $st->execute([$desde, $hasta]);
        return $st->fetchAll();
    }
}