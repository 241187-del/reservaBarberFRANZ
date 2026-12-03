<?php
class Cita
{
    // Devuelve false si el horario ya fue ocupado (RN-05)
    public static function crear(int $usuarioId, int $servicioId, string $fecha, string $hora): bool
    {
        try {
            $st = conectar()->prepare(
                'INSERT INTO citas (usuario_id, servicio_id, fecha, hora) VALUES (?, ?, ?, ?)'
            );
            $st->execute([$usuarioId, $servicioId, $fecha, $hora]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }

    public static function delUsuario(int $usuarioId): array
    {
        $st = conectar()->prepare(
            'SELECT c.id, c.fecha, TIME_FORMAT(c.hora, "%H:%i") AS hora, c.estado,
                    s.nombre AS servicio, s.precio
             FROM citas c
             JOIN servicios s ON s.id = c.servicio_id
             WHERE c.usuario_id = ?
             ORDER BY c.fecha DESC, c.hora DESC'
        );
        $st->execute([$usuarioId]);
        return $st->fetchAll();
    }

    // Solo el dueño puede cancelar, y solo citas futuras (RN-08)
    public static function cancelar(int $id, int $usuarioId): bool
    {
        $st = conectar()->prepare(
            'UPDATE citas SET estado = "cancelada"
             WHERE id = ? AND usuario_id = ?
               AND estado IN ("pendiente", "confirmada")
               AND TIMESTAMP(fecha, hora) > NOW()'
        );
        $st->execute([$id, $usuarioId]);
        return $st->rowCount() > 0;
    }
}