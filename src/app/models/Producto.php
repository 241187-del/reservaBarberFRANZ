<?php
class Producto
{
    // Productos activos para el catálogo público (RF-08)
    public static function listarActivos(): array
    {
        return conectar()
            ->query('SELECT id, nombre, descripcion, precio, stock, imagen
                     FROM productos WHERE activo = 1 ORDER BY nombre')
            ->fetchAll();
    }
}