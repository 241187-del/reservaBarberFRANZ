<?php
class Servicio
{
    // ---- Cliente ----

    public static function listarActivos(): array
    {
        return conectar()
            ->query('SELECT id, nombre, descripcion, duracion_min, precio
                     FROM servicios WHERE activo = 1 ORDER BY id')
            ->fetchAll();
    }

    public static function buscarActivo(int $id): ?array
    {
        $st = conectar()->prepare(
            'SELECT id, nombre, descripcion, duracion_min, precio
             FROM servicios WHERE id = ? AND activo = 1'
        );
        $st->execute([$id]);
        $fila = $st->fetch();
        return $fila ?: null;
    }

    // ---- Administrador (RF-11) ----

    // Todos los servicios, activos o no
    public static function listarTodos(): array
    {
        return conectar()
            ->query('SELECT id, nombre, descripcion, duracion_min, precio, activo
                     FROM servicios ORDER BY id')
            ->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $st = conectar()->prepare(
            'SELECT id, nombre, descripcion, duracion_min, precio, activo
             FROM servicios WHERE id = ?'
        );
        $st->execute([$id]);
        $fila = $st->fetch();
        return $fila ?: null;
    }

    public static function crear(array $d): void
    {
        $st = conectar()->prepare(
            'INSERT INTO servicios (nombre, descripcion, duracion_min, precio)
             VALUES (?, ?, ?, ?)'
        );
        $st->execute([$d['nombre'], $d['descripcion'], $d['duracion_min'], $d['precio']]);
    }

    public static function actualizar(int $id, array $d): void
    {
        $st = conectar()->prepare(
            'UPDATE servicios
             SET nombre = ?, descripcion = ?, duracion_min = ?, precio = ?
             WHERE id = ?'
        );
        $st->execute([$d['nombre'], $d['descripcion'], $d['duracion_min'], $d['precio'], $id]);
    }

    // Se desactiva en lugar de borrar, para no perder las citas ya registradas
    public static function cambiarActivo(int $id, bool $activo): void
    {
        $st = conectar()->prepare('UPDATE servicios SET activo = ? WHERE id = ?');
        $st->execute([$activo ? 1 : 0, $id]);
    }
}