<?php
class Galeria
{
    // Fotos y videos de los trabajos, los más recientes primero (RF-09)
    public static function listar(): array
    {
        return conectar()
            ->query('SELECT id, titulo, tipo, archivo
                     FROM galeria ORDER BY subido_en DESC, id DESC')
            ->fetchAll();
    }
}