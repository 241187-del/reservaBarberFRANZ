<section>
    <h2>Gestión de la galería</h2>

    <?php if ($aviso): ?>
        <p class="aviso"><?= e($aviso) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p class="alerta"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="formulario ancho" style="margin-left: 0;">
        <h3>Subir foto o video</h3>
        <form method="post" action="index.php?ruta=admin_galeria_subir" enctype="multipart/form-data">
            <label>Título (opcional)
                <input type="text" name="titulo" maxlength="100">
            </label>
            <label>Archivo
                <input type="file" name="archivo"
                       accept="image/jpeg,image/png,image/webp,video/mp4" required>
            </label>
            <p><small>Fotos JPG, PNG o WebP, hasta 5 MB. Videos MP4, hasta 30 MB.</small></p>
            <button type="submit">Subir</button>
        </form>
    </div>

    <h3 style="margin-top: 24px;">Trabajos publicados</h3>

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
                    <figcaption>
                        <?= e($t['titulo'] ?: 'Sin título') ?>
                        <form method="post" action="index.php?ruta=admin_galeria_eliminar"
                              onsubmit="return confirm('¿Eliminar este trabajo de la galería?');"
                              style="margin-top: 8px;">
                            <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                            <button type="submit" class="boton-chico">Eliminar</button>
                        </form>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>