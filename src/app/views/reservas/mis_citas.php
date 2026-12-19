<section>
    <h2>Mis citas</h2>

    <?php if ($aviso): ?>
        <p class="aviso"><?= e($aviso) ?></p>
    <?php endif; ?>

    <?php if (!$citas): ?>
        <p>Aún no tienes citas. <a href="index.php?ruta=reservar">Reserva la primera</a>.</p>
    <?php else: ?>
        <table class="tabla">
            <tr>
                <th>Servicio</th><th>Fecha</th><th>Hora</th><th>Precio</th><th>Estado</th><th></th>
            </tr>
            <?php foreach ($citas as $c): ?>
                <?php $futura = strtotime($c['fecha'] . ' ' . $c['hora']) > time(); ?>
                <tr>
                    <td><?= e($c['servicio']) ?></td>
                    <td><?= e(date('d/m/Y', strtotime($c['fecha']))) ?></td>
                    <td><?= e($c['hora']) ?></td>
                    <td>S/ <?= number_format($c['precio'], 2) ?></td>
                    <td><span class="estado <?= e($c['estado']) ?>"><?= e(ucfirst($c['estado'])) ?></span></td>
                    <td class="acciones">
                        <?php if ($c['estado'] === 'pendiente' && $futura): ?>
                            <a class="boton-chico oscuro enlace-boton"
                               href="index.php?ruta=reprogramar&id=<?= (int) $c['id'] ?>">Reprogramar</a>
                        <?php endif; ?>
                        <?php if ($c['estado'] !== 'cancelada' && $futura): ?>
                            <form method="post" action="index.php?ruta=cancelar"
                                  onsubmit="return confirm('¿Cancelar esta cita?');">
                                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                <button type="submit" class="boton-chico">Cancelar</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</section>