<section class="portada">
    <h1>Barber Franz</h1>
    <p>Reserva tu cita en línea, conoce nuestros servicios y productos.</p>
</section>

<section>
    <h2>Nuestros servicios</h2>
    <div class="tarjetas">
        <?php foreach ($servicios as $s): ?>
            <article class="tarjeta">
                <h3><?= htmlspecialchars($s['nombre']) ?></h3>
                <p><?= htmlspecialchars($s['descripcion']) ?></p>
                <p class="precio">S/ <?= number_format($s['precio'], 2) ?></p>
                <small><?= (int) $s['duracion_min'] ?> min</small>
            </article>
        <?php endforeach; ?>
    </div>
</section>