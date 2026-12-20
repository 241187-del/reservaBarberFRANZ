<?php
require_once RAIZ . '/app/models/Servicio.php';

class AdminServicioController
{
    // Lista de servicios + formulario para crear o editar
    public function index(): void
    {
        requerirAdmin();

        $editarId = (int) ($_GET['id'] ?? 0);
        $datos = ['nombre' => '', 'descripcion' => '', 'duracion_min' => 30, 'precio' => ''];

        if ($editarId) {
            $servicio = Servicio::buscar($editarId);
            if ($servicio) {
                $datos = $servicio;
            } else {
                $editarId = 0;
            }
        }

        $this->mostrar($datos, $editarId, []);
    }

    // Crea o actualiza un servicio
    public function guardar(): void
    {
        requerirAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirigir('admin_servicios');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $datos = [
            'nombre'       => trim($_POST['nombre'] ?? ''),
            'descripcion'  => trim($_POST['descripcion'] ?? ''),
            'duracion_min' => (int) ($_POST['duracion_min'] ?? 0),
            'precio'       => str_replace(',', '.', trim($_POST['precio'] ?? '')),
        ];

        $errores = [];
        if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 80) {
            $errores[] = 'El nombre es obligatorio (máximo 80 caracteres).';
        }
        if (mb_strlen($datos['descripcion']) > 255) {
            $errores[] = 'La descripción admite hasta 255 caracteres.';
        }
        if ($datos['duracion_min'] < 5 || $datos['duracion_min'] > 480) {
            $errores[] = 'La duración debe estar entre 5 y 480 minutos.';
        }
        if (!is_numeric($datos['precio']) || $datos['precio'] <= 0 || $datos['precio'] > 9999.99) {
            $errores[] = 'Ingresa un precio válido mayor que cero.';
        }
        if ($id && !Servicio::buscar($id)) {
            $errores[] = 'El servicio que intentas editar no existe.';
        }

        if ($errores) {
            $this->mostrar($datos, $id, $errores);
            return;
        }

        $datos['precio'] = round((float) $datos['precio'], 2);

        if ($id) {
            Servicio::actualizar($id, $datos);
            $_SESSION['aviso'] = 'El servicio fue actualizado.';
        } else {
            Servicio::crear($datos);
            $_SESSION['aviso'] = 'El servicio fue agregado.';
        }
        redirigir('admin_servicios');
    }

    // Activa o desactiva un servicio (no se borra)
    public function cambiarEstado(): void
    {
        requerirAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id     = (int) ($_POST['id'] ?? 0);
            $activo = ($_POST['activo'] ?? '') === '1';

            if (Servicio::buscar($id)) {
                Servicio::cambiarActivo($id, $activo);
                $_SESSION['aviso'] = $activo
                    ? 'El servicio fue activado.'
                    : 'El servicio fue desactivado y ya no se puede reservar.';
            }
        }
        redirigir('admin_servicios');
    }

    private function mostrar(array $datos, int $editarId, array $errores): void
    {
        $aviso = $_SESSION['aviso'] ?? '';
        unset($_SESSION['aviso']);

        vista('admin/servicios', [
            'servicios' => Servicio::listarTodos(),
            'datos'     => $datos,
            'editarId'  => $editarId,
            'errores'   => $errores,
            'aviso'     => $aviso,
        ]);
    }
}