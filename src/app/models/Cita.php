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

    // Una cita del cliente, solo si le pertenece
    public static function buscarPropia(int $id, int $usuarioId): ?array
    {
        $st = conectar()->prepare(
            'SELECT c.id, c.fecha, TIME_FORMAT(c.hora, "%H:%i") AS hora, c.estado,
                    s.nombre AS servicio, s.precio
             FROM citas c
             JOIN servicios s ON s.id = c.servicio_id
             WHERE c.id = ? AND c.usuario_id = ?'
        );
        $st->execute([$id, $usuarioId]);
        $fila = $st->fetch();
        return $fila ?: null;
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

    // CU-06 / RN-07: solo citas propias, pendientes y futuras.
    // Devuelve false si el nuevo horario ya está ocupado o la cita no se puede mover.
    public static function reprogramar(int $id, int $usuarioId, string $fecha, string $hora): bool
    {
        try {
            $st = conectar()->prepare(
                'UPDATE citas SET fecha = ?, hora = ?
                 WHERE id = ? AND usuario_id = ?
                   AND estado = "pendiente"
                   AND TIMESTAMP(fecha, hora) > NOW()'
            );
            $st->execute([$fecha, $hora, $id, $usuarioId]);
            return $st->rowCount() > 0;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }

    // ---- Administrador (RF-10) ----

    // Todas las citas, con filtros opcionales por fecha y estado
    public static function todas(string $fecha = '', string $estado = ''): array
    {
        $sql = 'SELECT c.id, c.fecha, TIME_FORMAT(c.hora, "%H:%i") AS hora, c.estado,
                       s.nombre AS servicio, s.precio,
                       CONCAT(u.nombres, " ", u.apellidos) AS cliente, u.telefono
                FROM citas c
                JOIN servicios s ON s.id = c.servicio_id
                JOIN usuarios u ON u.id = c.usuario_id
                WHERE 1 = 1';
        $params = [];

        if ($fecha !== '') {
            $sql .= ' AND c.fecha = ?';
            $params[] = $fecha;
        }
        if ($estado !== '') {
            $sql .= ' AND c.estado = ?';
            $params[] = $estado;
        }

        $sql .= ' ORDER BY c.fecha ASC, c.hora ASC';

        $st = conectar()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    // Confirmar: solo desde "pendiente". Cancelar: desde "pendiente" o "confirmada".
    public static function cambiarEstado(int $id, string $nuevo): bool
    {
        if ($nuevo === 'confirmada') {
            $sql = 'UPDATE citas SET estado = "confirmada" WHERE id = ? AND estado = "pendiente"';
        } elseif ($nuevo === 'cancelada') {
            $sql = 'UPDATE citas SET estado = "cancelada"
                    WHERE id = ? AND estado IN ("pendiente", "confirmada")';
        } else {
            return false;
        }

        $st = conectar()->prepare($sql);
        $st->execute([$id]);
        return $st->rowCount() > 0;
    }

    // Números para el panel del administrador
    public static function resumen(): array
    {
        $pdo = conectar();
        return [
            'pendientes' => (int) $pdo->query(
                'SELECT COUNT(*) FROM citas WHERE estado = "pendiente" AND fecha >= CURDATE()'
            )->fetchColumn(),
            'hoy' => (int) $pdo->query(
                'SELECT COUNT(*) FROM citas WHERE fecha = CURDATE() AND estado <> "cancelada"'
            )->fetchColumn(),
            'confirmadas' => (int) $pdo->query(
                'SELECT COUNT(*) FROM citas WHERE estado = "confirmada" AND fecha >= CURDATE()'
            )->fetchColumn(),
        ];
    }
}