<section class="formulario ancho">
    <h2>Reprogramar cita</h2>

    <p>
        Cita actual: <strong><?= e($cita['servicio']) ?></strong> el
        <strong><?= e(date('d/m/Y', strtotime($cita['fecha']))) ?></strong>
        a las <strong><?= e($cita['hora']) ?></strong>.
    </p>

    <?php if ($error): ?>
        <p class="alerta"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="get" action="index.php">
        <input type="hidden" name="ruta" value="reprogramar">
        <input type="hidden" name="id" value="<?= (int) $cita['id'] ?>">
        <label>Nueva fecha
            <input type="date" name="fecha" value="<?= e($fecha) ?>"
                   min="<?= e($min) ?>" max="<?= e($max) ?>" required>
        </label>
        <button type="submit">Ver horarios disponibles</button>
    </form>

    <?php if ($buscado): ?>
        <?php if (!$horas): ?>
            <p class="alerta">Sin disponibilidad para esa fecha. Elige otra fecha.</p>
        <?php else: ?>
            <h3>Horarios libres</h3>
            <form method="post" action="index.php?ruta=reprogramar">
                <input type="hidden" name="id" value="<?= (int) $cita['id'] ?>">
                <input type="hidden" name="fecha" value="<?= e($fecha) ?>">
                <div class="horas">
                    <?php foreach ($horas as $h): ?>
                        <label class="hora">
                            <input type="radio" name="hora" value="<?= e($h) ?>" required>
                            <?= e($h) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <button type="submit">Confirmar nuevo horario</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>

    <p><a href="index.php?ruta=mis_citas">Volver a mis citas</a></p>
</section>