<?php
class Servicio
{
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
}