<section>
    <h2>Panel de administración</h2>

    <div class="tarjetas">
        <article class="tarjeta">
            <h3>Pendientes</h3>
            <p class="cifra"><?= (int) $resumen['pendientes'] ?></p>
            <small>Citas por confirmar</small>
        </article>
        <article class="tarjeta">
            <h3>Hoy</h3>
            <p class="cifra"><?= (int) $resumen['hoy'] ?></p>
            <small>Citas de hoy</small>
        </article>
        <article class="tarjeta">
            <h3>Confirmadas</h3>
            <p class="cifra"><?= (int) $resumen['confirmadas'] ?></p>
            <small>Próximas citas confirmadas</small>
        </article>
    </div>

    <p style="margin-top: 24px;">
        <a class="boton-enlace" href="index.php?ruta=admin_citas&estado=pendiente">
            Ver citas pendientes
        </a>
        <a class="boton-enlace" href="index.php?ruta=admin_citas">
            Ver todas las citas
        </a>
    </p>
</section>