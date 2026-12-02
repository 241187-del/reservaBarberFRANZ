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
}