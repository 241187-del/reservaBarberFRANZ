<?php
class Horario
{
    // ---- Cliente ----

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

    // ---- Administrador (RF-12) ----

    // Todos los bloques, ordenados por día y hora
    public static function todos(): array
    {
        return conectar()
            ->query('SELECT id, dia_semana, TIME_FORMAT(hora, "%H:%i") AS hora, activo
                     FROM horarios ORDER BY dia_semana, hora')
            ->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $st = conectar()->prepare(
            'SELECT id, dia_semana, TIME_FORMAT(hora, "%H:%i") AS hora, activo
             FROM horarios WHERE id = ?'
        );
        $st->execute([$id]);
        $fila = $st->fetch();
        return $fila ?: null;
    }

    // Devuelve false si ese bloque ya existe para ese día
    public static function agregar(int $dia, string $hora): bool
    {
        try {
            $st = conectar()->prepare('INSERT INTO horarios (dia_semana, hora) VALUES (?, ?)');
            $st->execute([$dia, $hora . ':00']);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }

    // Se desactiva en lugar de borrar, para no afectar citas ya registradas
    public static function cambiarActivo(int $id, bool $activo): void
    {
        $st = conectar()->prepare('UPDATE horarios SET activo = ? WHERE id = ?');
        $st->execute([$activo ? 1 : 0, $id]);
    }
}