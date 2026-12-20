<?php $esInicio = (($_GET['ruta'] ?? 'inicio') === 'inicio'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f0f10">
    <meta name="description" content="Reserva tu cita en Barber Franz: cortes, afeitado, pintado y más.">
    <title>Barber Franz · Reserva tu cita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Oswald:wght@500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>✂️</text></svg>">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="<?= $esInicio ? 'es-inicio' : '' ?>">
<?php require RAIZ . '/app/views/layout/menu.php'; ?>
<main class="contenedor">