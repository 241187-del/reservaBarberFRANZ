<section>
    <h2>Galería de trabajos</h2>
    <p>Conoce la calidad de los trabajos realizados en Barber Franz.</p>

    <?php if (!$trabajos): ?>
        <p>Aún no hay trabajos publicados.</p>
    <?php else: ?>
        <div class="galeria">
            <?php foreach ($trabajos as $t): ?>
                <figure class="trabajo">
                    <?php if ($t['tipo'] === 'video'): ?>
                        <video controls preload="metadata" src="img/galeria/<?= e($t['archivo']) ?>"></video>
                    <?php else: ?>
                        <img src="img/galeria/<?= e($t['archivo']) ?>" alt="<?= e($t['titulo']) ?>">
                    <?php endif; ?>
                    <?php if ($t['titulo']): ?>
                        <figcaption><?= e($t['titulo']) ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>