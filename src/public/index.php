<?php
define('RAIZ', dirname(__DIR__));

// La cookie de sesión no es accesible desde JavaScript y no viaja en envíos de otros sitios
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

date_default_timezone_set('America/Lima');
require RAIZ . '/config/database.php';

function vista(string $nombre, array $datos = []): void
{
    extract($datos);
    require RAIZ . '/app/views/layout/cabecera.php';
    require RAIZ . "/app/views/$nombre.php";
    require RAIZ . '/app/views/layout/pie.php';
}

// Escapa texto para mostrarlo de forma segura en HTML
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function redirigir(string $ruta): void
{
    header('Location: index.php?ruta=' . $ruta);
    exit;
}

function usuarioActual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

// RN-03: las reservas exigen sesión iniciada
function requerirLogin(): void
{
    if (!usuarioActual()) {
        $_SESSION['volver'] = $_GET['ruta'] ?? 'inicio';
        redirigir('login');
    }
}

// Solo el administrador puede entrar a las pantallas de gestión
function requerirAdmin(): void
{
    requerirLogin();
    if (usuarioActual()['rol'] !== 'admin') {
        http_response_code(403);
        echo 'Acceso denegado';
        exit;
    }
}

// Token secreto de la sesión, para proteger los formularios (CSRF)
function tokenCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Toda petición POST debe traer el token correcto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enviado = (string) ($_POST['_token'] ?? '');
    if (!hash_equals(tokenCsrf(), $enviado)) {
        http_response_code(403);
        echo 'Solicitud no válida. Recarga la página e inténtalo de nuevo.';
        exit;
    }
}

// Agrega el token oculto a cada formulario <form method="post"> de la página
$token = tokenCsrf();
ob_start(function (string $html) use ($token): string {
    return preg_replace_callback(
        '/<form\b[^>]*\bmethod="post"[^>]*>/i',
        fn(array $m): string => $m[0] . '<input type="hidden" name="_token" value="' . $token . '">',
        $html
    );
});

// Rutas del sistema: 'ruta' => [Controlador, método]
$rutas = [
    'inicio'          => ['InicioController', 'index'],
    'registro'        => ['AuthController', 'registro'],
    'login'           => ['AuthController', 'login'],
    'logout'          => ['AuthController', 'logout'],
    'reservar'        => ['ReservaController', 'reservar'],
    'confirmar'       => ['ReservaController', 'confirmar'],
    'mis_citas'       => ['ReservaController', 'mis_citas'],
    'cancelar'        => ['ReservaController', 'cancelar'],
    'reprogramar'     => ['ReservaController', 'reprogramar'],
    'catalogo'        => ['CatalogoController', 'index'],
    'galeria'         => ['GaleriaController', 'index'],
    'admin'           => ['AdminController', 'panel'],
    'admin_citas'     => ['AdminController', 'citas'],
    'admin_estado'    => ['AdminController', 'cambiarEstado'],
    'admin_servicios' => ['AdminServicioController', 'index'],
    'admin_servicio_guardar' => ['AdminServicioController', 'guardar'],
    'admin_servicio_estado'  => ['AdminServicioController', 'cambiarEstado'],
    'admin_horarios'         => ['AdminHorarioController', 'index'],
    'admin_horario_agregar'  => ['AdminHorarioController', 'agregar'],
    'admin_horario_estado'   => ['AdminHorarioController', 'cambiarEstado'],
    'admin_productos'        => ['AdminProductoController', 'index'],
    'admin_producto_guardar' => ['AdminProductoController', 'guardar'],
    'admin_producto_estado'  => ['AdminProductoController', 'cambiarEstado'],
    'admin_galeria'          => ['AdminGaleriaController', 'index'],
    'admin_galeria_subir'    => ['AdminGaleriaController', 'subir'],
    'admin_galeria_eliminar' => ['AdminGaleriaController', 'eliminar'],
    'admin_reportes'         => ['AdminReporteController', 'index'],
    'admin_reportes_csv'     => ['AdminReporteController', 'csv'],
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