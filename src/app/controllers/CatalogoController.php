<?php
require_once RAIZ . '/app/models/Producto.php';

class CatalogoController
{
    // RF-08: cualquier visitante puede ver el catálogo, sin iniciar sesión
    public function index(): void
    {
        vista('catalogo/lista', [
            'productos' => Producto::listarActivos(),
        ]);
    }
}