<section>
    <h2>Reportes de reservas</h2>

    <form method="get" action="index.php" class="filtros">
        <input type="hidden" name="ruta" value="admin_reportes">
        <label>Desde
            <input type="date" name="desde" value="<?= e($desde) ?>" required>
        </label>
        <label>Hasta
            <input type="date" name="hasta" value="<?= e($hasta) ?>" required>
        </label>
        <button type="submit" class="boton-chico oscuro">Ver reporte</button>
        <a href="index.php?ruta=admin_reportes">Mes actual</a>
    </form>

    <?php if ($error): ?>
        <p class="alerta"><?= e($error) ?></p>
    <?php else: ?>

        <div class="tarjetas">
            <article class="tarjeta">
                <h3>Total de citas</h3>
                <p class="cifra"><?= (int) $total ?></p>
            </article>
            <article class="tarjeta">
                <h3>Pendientes</h3>
                <p class="cifra"><?= (int) $estados['pendiente'] ?></p>
            </article>
            <article class="tarjeta">
                <h3>Confirmadas</h3>
                <p class="cifra"><?= (int) $estados['confirmada'] ?></p>
            </article>
            <article class="tarjeta">
                <h3>Canceladas</h3>
                <p class="cifra"><?= (int) $estados['cancelada'] ?></p>
            </article>
            <article class="tarjeta">
                <h3>Ingresos estimados</h3>
                <p class="cifra">S/ <?= number_format((float) $ingresos, 2) ?></p>
                <small>Suma de citas confirmadas</small>
            </article>
        </div>

        <h3 style="margin-top: 24px;">Por servicio</h3>
        <?php if (!$servicios): ?>
            <p>No hay citas en ese rango de fechas.</p>
        <?php else: ?>
            <table class="tabla">
                <tr>
                    <th>Servicio</th><th>Total</th><th>Pendientes</th>
                    <th>Confirmadas</th><th>Canceladas</th><th>Ingresos estimados</th>
                </tr>
                <?php foreach ($servicios as $s): ?>
                    <tr>
                        <td><?= e($s['nombre']) ?></td>
                        <td><?= (int) $s['total'] ?></td>
                        <td><?= (int) $s['pendientes'] ?></td>
                        <td><?= (int) $s['confirmadas'] ?></td>
                        <td><?= (int) $s['canceladas'] ?></td>
                        <td>S/ <?= number_format((float) $s['ingresos'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <p style="margin-top: 16px;">
                <a class="boton-enlace"
                   href="index.php?ruta=admin_reportes_csv&desde=<?= e($desde) ?>&hasta=<?= e($hasta) ?>">
                    Descargar detalle en CSV
                </a>
            </p>
        <?php endif; ?>

    <?php endif; ?>
</section>