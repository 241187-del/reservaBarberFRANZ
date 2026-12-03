<?php
class Horario
{
    // Devuelve los bloques libres ("09:00", "10:00"...) de una fecha
    public static function disponibles(string $fecha): array
    {
        $dia = (int) date('N', strtotime($fecha)); // 1 = lunes ... 7 = domingo

        $st = conectar()->prepare(
            'SELECT TIME_FORMAT(h.hora, "%H:%i") AS hora
             FROM horarios h
             WHERE h.activo = 1 AND h.dia_semana = ?
               AND h.hora NOT IN (
                   SELECT c.hora FROM citas c
                   WHERE c.fecha = ? AND c.estado <> "cancelada"
               )
             ORDER BY h.hora'
        );
        $st->execute([$dia, $fecha]);
        $horas = $st->fetchAll(PDO::FETCH_COLUMN);

        // Si la fecha es hoy, no ofrecer horas que ya pasaron
        if ($fecha === date('Y-m-d')) {
            $ahora = date('H:i');
            $horas = array_values(array_filter($horas, fn($h) => $h > $ahora));
        }
        return $horas;
    }
}