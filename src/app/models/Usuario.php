<?php
class Usuario
{
    public static function crear(array $d): int
    {
        $pdo = conectar();
        $st = $pdo->prepare(
            'INSERT INTO usuarios (nombres, apellidos, telefono, email, password_hash, rol)
             VALUES (?, ?, ?, ?, ?, "cliente")'
        );
        $st->execute([
            $d['nombres'],
            $d['apellidos'],
            $d['telefono'],
            $d['email'],
            password_hash($d['password'], PASSWORD_DEFAULT),
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function buscarPorEmail(string $email): ?array
    {
        $st = conectar()->prepare('SELECT * FROM usuarios WHERE email = ?');
        $st->execute([$email]);
        $fila = $st->fetch();
        return $fila ?: null;
    }
}