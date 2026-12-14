<section>
    <h2>Catálogo de productos</h2>
    <p>Consulta los productos disponibles en la barbería. Puedes adquirirlos en el local.</p>

    <?php if (!$productos): ?>
        <p>Por ahora no hay productos disponibles.</p>
    <?php else: ?>
        <div class="tarjetas">
            <?php foreach ($productos as $p): ?>
                <article class="tarjeta">
                    <?php if ($p['imagen']): ?>
                        <img class="foto" src="img/productos/<?= e($p['imagen']) ?>"
                             alt="<?= e($p['nombre']) ?>">
                    <?php endif; ?>
                    <h3><?= e($p['nombre']) ?></h3>
                    <p><?= e($p['descripcion']) ?></p>
                    <p class="precio">S/ <?= number_format($p['precio'], 2) ?></p>
                    <?php if ((int) $p['stock'] > 0): ?>
                        <small class="stock">Disponible</small>
                    <?php else: ?>
                        <small class="agotado">Agotado</small>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>