<?php
class Galeria
{
    // ---- Cliente ----

    // Fotos y videos de los trabajos, los más recientes primero (RF-09)
    public static function listar(): array
    {
        return conectar()
            ->query('SELECT id, titulo, tipo, archivo
                     FROM galeria ORDER BY subido_en DESC, id DESC')
            ->fetchAll();
    }

    // ---- Administrador (RF-14) ----

    public static function buscar(int $id): ?array
    {
        $st = conectar()->prepare(
            'SELECT id, titulo, tipo, archivo FROM galeria WHERE id = ?'
        );
        $st->execute([$id]);
        $fila = $st->fetch();
        return $fila ?: null;
    }

    public static function crear(string $titulo, string $tipo, string $archivo): void
    {
        $st = conectar()->prepare(
            'INSERT INTO galeria (titulo, tipo, archivo) VALUES (?, ?, ?)'
        );
        $st->execute([$titulo, $tipo, $archivo]);
    }

    public static function eliminar(int $id): void
    {
        $st = conectar()->prepare('DELETE FROM galeria WHERE id = ?');
        $st->execute([$id]);
    }
}