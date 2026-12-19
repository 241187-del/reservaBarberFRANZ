<?php
require_once RAIZ . '/app/models/Galeria.php';

class GaleriaController
{
    // RF-09: cualquier visitante puede ver la galería, sin iniciar sesión
    public function index(): void
    {
        vista('galeria/lista', [
            'trabajos' => Galeria::listar(),
        ]);
    }
}