<section class="hero">
    <div class="hero-grid">
        <div class="hero-texto">
            <p class="hero-etiqueta">Barber Franz · Style Club</p>
            <h1><span>Tu mejor corte,</span> a un clic</h1>
            <hr class="hero-linea">
            <p class="hero-sub">Cortes, diseños, afeitado y más. Reserva tu cita en línea en menos de un minuto.</p>
            <div class="botones">
                <a class="boton-borde" href="index.php?ruta=reservar">Reservar una cita</a>
                <a class="boton-borde suave" href="#servicios">Ver servicios</a>
            </div>
            <p class="hero-tel">¿Prefieres llamar? <a href="tel:+51973305089">973 305 089</a></p>
        </div>
        <div class="hero-foto">
            <img src="img/portada.jpg" alt="Corte con diseño en Barber Franz Style Club">
        </div>
    </div>
</section>

<section class="seccion" id="servicios">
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