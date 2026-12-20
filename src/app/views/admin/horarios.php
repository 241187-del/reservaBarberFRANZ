<section>
    <h2>Gestión de horarios</h2>
    <p>Los bloques activos son los que los clientes pueden elegir al reservar.</p>

    <?php if ($aviso): ?>
        <p class="aviso"><?= e($aviso) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p class="alerta"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="formulario ancho" style="margin-left: 0;">
        <h3>Agregar bloque</h3>
        <form method="post" action="index.php?ruta=admin_horario_agregar">
            <label>Día
                <select name="dia" required>
                    <?php foreach ($dias as $n => $nombre): ?>
                        <option value="<?= (int) $n ?>"><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Hora
                <input type="time" name="hora" required>
            </label>
            <button type="submit">Agregar bloque</button>
        </form>
    </div>

    <div class="dias">
        <?php foreach ($dias as $n => $nombre): ?>
            <article class="tarjeta">
                <h3><?= e($nombre) ?></h3>

                <?php if (!$porDia[$n]): ?>
                    <p><small>Sin bloques. Este día no se atiende.</small></p>
                <?php else: ?>
                    <div class="bloques">
                        <?php foreach ($porDia[$n] as $h): ?>
                            <form method="post" action="index.php?ruta=admin_horario_estado">
                                <input type="hidden" name="id" value="<?= (int) $h['id'] ?>">
                                <input type="hidden" name="activo" value="<?= $h['activo'] ? '0' : '1' ?>">
                                <button type="submit"
                                        class="bloque <?= $h['activo'] ? 'activo' : 'inactivo' ?>"
                                        title="<?= $h['activo'] ? 'Clic para desactivar' : 'Clic para activar' ?>">
                                    <?= e($h['hora']) ?>
                                </button>
                            </form>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>

    <p><small>Verde: disponible para reservar. Gris: desactivado. Haz clic en un bloque para cambiarlo.</small></p>
</section>