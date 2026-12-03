<section class="formulario ancho">
    <h2>Reservar cita</h2>

    <?php if ($error): ?>
        <p class="alerta"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="get" action="index.php">
        <input type="hidden" name="ruta" value="reservar">
        <label>Servicio
            <select name="servicio" required>
                <option value="">Elige un servicio</option>
                <?php foreach ($servicios as $s): ?>
                    <option value="<?= (int) $s['id'] ?>" <?= $servicioId === (int) $s['id'] ? 'selected' : '' ?>>
                        <?= e($s['nombre']) ?> — S/ <?= number_format($s['precio'], 2) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Fecha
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
            <form method="post" action="index.php?ruta=confirmar">
                <input type="hidden" name="servicio" value="<?= (int) $servicioId ?>">
                <input type="hidden" name="fecha" value="<?= e($fecha) ?>">
                <div class="horas">
                    <?php foreach ($horas as $h): ?>
                        <label class="hora">
                            <input type="radio" name="hora" value="<?= e($h) ?>" required>
                            <?= e($h) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <button type="submit">Confirmar reserva</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</section>