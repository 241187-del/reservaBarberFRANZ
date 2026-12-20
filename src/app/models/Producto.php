<?php
class Producto
{
    // ---- Cliente ----

    // Productos activos para el catálogo público (RF-08)
    public static function listarActivos(): array
    {
        return conectar()
            ->query('SELECT id, nombre, descripcion, precio, stock, imagen
                     FROM productos WHERE activo = 1 ORDER BY nombre')
            ->fetchAll();
    }

    // ---- Administrador (RF-13) ----

    // Todos los productos, activos o no
    public static function listarTodos(): array
    {
        return conectar()
            ->query('SELECT id, nombre, descripcion, precio, stock, imagen, activo
                     FROM productos ORDER BY nombre')
            ->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $st = conectar()->prepare(
            'SELECT id, nombre, descripcion, precio, stock, imagen, activo
             FROM productos WHERE id = ?'
        );
        $st->execute([$id]);
        $fila = $st->fetch();
        return $fila ?: null;
    }

    public static function crear(array $d): void
    {
        $st = conectar()->prepare(
            'INSERT INTO productos (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)'
        );
        $st->execute([$d['nombre'], $d['descripcion'], $d['precio'], $d['stock']]);
    }

    public static function actualizar(int $id, array $d): void
    {
        $st = conectar()->prepare(
            'UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?
             WHERE id = ?'
        );
        $st->execute([$d['nombre'], $d['descripcion'], $d['precio'], $d['stock'], $id]);
    }

    // Se desactiva en lugar de borrar
    public static function cambiarActivo(int $id, bool $activo): void
    {
        $st = conectar()->prepare('UPDATE productos SET activo = ? WHERE id = ?');
        $st->execute([$activo ? 1 : 0, $id]);
    }
}