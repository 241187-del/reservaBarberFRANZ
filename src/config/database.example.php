<?php
// Copia este archivo como database.php y completa tus datos.
function conectar(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host    = '127.0.0.1';
        $puerto  = 3306;          // en XAMPP puede ser 3306 o 3307
        $bd      = 'barberfranz';
        $usuario = 'root';
        $clave   = 'TU_CLAVE';

        $dsn = "mysql:host=$host;port=$puerto;dbname=$bd;charset=utf8mb4";
        $pdo = new PDO($dsn, $usuario, $clave, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}