<header class="menu">
    <span class="logo">Barber Franz</span>
    <nav>
        <a href="index.php?ruta=inicio">Inicio</a>
        <a href="index.php?ruta=catalogo">Catálogo</a>
        <a href="index.php?ruta=galeria">Galería</a>

        <?php if (usuarioActual() && usuarioActual()['rol'] === 'admin'): ?>
            <a href="index.php?ruta=admin">Panel</a>
            <a href="index.php?ruta=admin_citas">Citas</a>
            <a href="index.php?ruta=admin_servicios">Servicios</a>
            <a href="index.php?ruta=admin_horarios">Horarios</a>
            <a href="index.php?ruta=admin_productos">Productos</a>
            <a href="index.php?ruta=admin_galeria">Fotos</a>
            <a href="index.php?ruta=admin_reportes">Reportes</a>
        <?php else: ?>
            <a href="index.php?ruta=reservar">Reservar</a>
            <?php if (usuarioActual()): ?>
                <a href="index.php?ruta=mis_citas">Mis citas</a>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (usuarioActual()): ?>
            <span class="saludo">Hola, <?= e(usuarioActual()['nombres']) ?></span>
            <a href="index.php?ruta=logout">Cerrar sesión</a>
        <?php else: ?>
            <a href="index.php?ruta=login">Iniciar sesión</a>
            <a href="index.php?ruta=registro">Registrarse</a>
        <?php endif; ?>
    </nav>
</header>