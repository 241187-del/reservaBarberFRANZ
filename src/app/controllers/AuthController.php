<?php
require_once RAIZ . '/app/models/Usuario.php';

class AuthController
{
    public function registro(): void
    {
        $errores = [];
        $datos = ['nombres' => '', 'apellidos' => '', 'telefono' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombres'   => trim($_POST['nombres'] ?? ''),
                'apellidos' => trim($_POST['apellidos'] ?? ''),
                'telefono'  => trim($_POST['telefono'] ?? ''),
                'email'     => strtolower(trim($_POST['email'] ?? '')),
            ];
            $password  = $_POST['password'] ?? '';
            $confirmar = $_POST['confirmar'] ?? '';

            if ($datos['nombres'] === '' || $datos['apellidos'] === '') {
                $errores[] = 'Ingresa tus nombres y apellidos.';
            }
            if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'Ingresa un correo electrónico válido.';
            }
            if ($datos['telefono'] !== '' && !preg_match('/^[0-9+ ]{6,20}$/', $datos['telefono'])) {
                $errores[] = 'El teléfono solo puede tener números.';
            }
            if (strlen($password) < 6) {
                $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
            }
            if ($password !== $confirmar) {
                $errores[] = 'Las contraseñas no coinciden.';
            }
            if (!$errores && Usuario::buscarPorEmail($datos['email'])) {
                $errores[] = 'Ese correo ya está registrado.';
            }

            if (!$errores) {
                $datos['password'] = $password;
                $id = Usuario::crear($datos);
                session_regenerate_id(true);
                $_SESSION['usuario'] = [
                    'id' => $id, 'nombres' => $datos['nombres'], 'rol' => 'cliente',
                ];
                $this->despuesDeIngresar();
            }
        }

        vista('auth/registro', ['errores' => $errores, 'datos' => $datos]);
    }

    public function login(): void
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = strtolower(trim($_POST['email'] ?? ''));
            $usuario = Usuario::buscarPorEmail($email);

            if ($usuario && password_verify($_POST['password'] ?? '', $usuario['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['usuario'] = [
                    'id' => (int) $usuario['id'],
                    'nombres' => $usuario['nombres'],
                    'rol' => $usuario['rol'],
                ];
                $this->despuesDeIngresar();
            }
            $error = 'Correo o contraseña incorrectos.';
        }

        vista('auth/login', ['error' => $error]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        redirigir('inicio');
    }

    // Vuelve a la página que pedía sesión (por ejemplo, reservar)
    private function despuesDeIngresar(): void
    {
        $volver = $_SESSION['volver'] ?? 'inicio';
        unset($_SESSION['volver']);
        if (!preg_match('/^[a-z_]+$/', $volver)) {
            $volver = 'inicio';
        }
        redirigir($volver);
    }
}