<?php
require_once RAIZ . '/app/models/Servicio.php';

class InicioController
{
    public function index(): void
    {
        $servicios = Servicio::listarActivos();
        vista('inicio/index', ['servicios' => $servicios]);
    }
}