<?php
define('RAIZ', dirname(__DIR__));
require RAIZ . '/config/database.php';

function vista(string $nombre, array $datos = []): void
{
    extract($datos);
    require RAIZ . '/app/views/layout/cabecera.php';
    require RAIZ . "/app/views/$nombre.php";
    require RAIZ . '/app/views/layout/pie.php';
}

// Rutas del sistema: 'ruta' => [Controlador, método]
$rutas = [
    'inicio' => ['InicioController', 'index'],
];

$ruta = $_GET['ruta'] ?? 'inicio';
if (!isset($rutas[$ruta])) {
    http_response_code(404);
    echo 'Página no encontrada';
    exit;
}

[$clase, $metodo] = $rutas[$ruta];
require RAIZ . "/app/controllers/$clase.php";
(new $clase())->$metodo();