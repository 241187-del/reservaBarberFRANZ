<?php
require_once RAIZ . '/app/models/Producto.php';

class AdminProductoController
{
    // Lista de productos + formulario para crear o editar
    public function index(): void
    {
        requerirAdmin();

        $editarId = (int) ($_GET['id'] ?? 0);
        $datos = ['nombre' => '', 'descripcion' => '', 'precio' => '', 'stock' => 0];

        if ($editarId) {
            $producto = Producto::buscar($editarId);
            if ($producto) {
                $datos = $producto;
            } else {
                $editarId = 0;
            }
        }

        $this->mostrar($datos, $editarId, []);
    }

    // Crea o actualiza un producto
    public function guardar(): void
    {
        requerirAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirigir('admin_productos');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $datos = [
            'nombre'      => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio'      => str_replace(',', '.', trim($_POST['precio'] ?? '')),
            'stock'       => trim($_POST['stock'] ?? ''),
        ];

        $errores = [];
        if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 100) {
            $errores[] = 'El nombre es obligatorio (máximo 100 caracteres).';
        }
        if (mb_strlen($datos['descripcion']) > 255) {
            $errores[] = 'La descripción admite hasta 255 caracteres.';
        }
        if (!is_numeric($datos['precio']) || $datos['precio'] <= 0 || $datos['precio'] > 9999.99) {
            $errores[] = 'Ingresa un precio válido mayor que cero.';
        }
        if (!ctype_digit($datos['stock']) || (int) $datos['stock'] > 100000) {
            $errores[] = 'El stock debe ser un número entero, cero o mayor.';
        }
        if ($id && !Producto::buscar($id)) {
            $errores[] = 'El producto que intentas editar no existe.';
        }

        if ($errores) {
            $this->mostrar($datos, $id, $errores);
            return;
        }

        $datos['precio'] = round((float) $datos['precio'], 2);
        $datos['stock']  = (int) $datos['stock'];

        if ($id) {
            Producto::actualizar($id, $datos);
            $_SESSION['aviso'] = 'El producto fue actualizado.';
        } else {
            Producto::crear($datos);
            $_SESSION['aviso'] = 'El producto fue agregado.';
        }
        redirigir('admin_productos');
    }

    // Activa o desactiva un producto (no se borra)
    public function cambiarEstado(): void
    {
        requerirAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id     = (int) ($_POST['id'] ?? 0);
            $activo = ($_POST['activo'] ?? '') === '1';

            if (Producto::buscar($id)) {
                Producto::cambiarActivo($id, $activo);
                $_SESSION['aviso'] = $activo
                    ? 'El producto fue activado y se muestra en el catálogo.'
                    : 'El producto fue desactivado y ya no se muestra en el catálogo.';
            }
        }
        redirigir('admin_productos');
    }

    private function mostrar(array $datos, int $editarId, array $errores): void
    {
        $aviso = $_SESSION['aviso'] ?? '';
        unset($_SESSION['aviso']);

        vista('admin/productos', [
            'productos' => Producto::listarTodos(),
            'datos'     => $datos,
            'editarId'  => $editarId,
            'errores'   => $errores,
            'aviso'     => $aviso,
        ]);
    }
}