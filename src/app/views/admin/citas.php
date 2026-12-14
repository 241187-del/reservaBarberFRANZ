<section>
    <h2>Citas de los clientes</h2>

    <?php if ($aviso): ?>
        <p class="aviso"><?= e($aviso) ?></p>
    <?php endif; ?>

    <form method="get" action="index.php" class="filtros">
        <input type="hidden" name="ruta" value="admin_citas">
        <label>Fecha
            <input type="date" name="fecha" value="<?= e($fecha) ?>">
        </label>
        <label>Estado
            <select name="estado">
                <option value="">Todos</option>
                <?php foreach (['pendiente', 'confirmada', 'cancelada'] as $op): ?>
                    <option value="<?= $op ?>" <?= $estado === $op ? 'selected' : '' ?>>
                        <?= e(ucfirst($op)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit" class="boton-chico oscuro">Filtrar</button>
        <a href="index.php?ruta=admin_citas">Limpiar</a>
    </form>

    <?php if (!$citas): ?>
        <p>No hay citas con esos filtros.</p>
    <?php else: ?>
        <table class="tabla">
            <tr>
                <th>Fecha</th><th>Hora</th><th>Cliente</th><th>Teléfono</th>
                <th>Servicio</th><th>Estado</th><th>Acciones</th>
            </tr>
            <?php foreach ($citas as $c): ?>
                <tr>
                    <td><?= e(date('d/m/Y', strtotime($c['fecha']))) ?></td>
                    <td><?= e($c['hora']) ?></td>
                    <td><?= e($c['cliente']) ?></td>
                    <td><?= e($c['telefono']) ?></td>
                    <td><?= e($c['servicio']) ?> (S/ <?= number_format($c['precio'], 2) ?>)</td>
                    <td><span class="estado <?= e($c['estado']) ?>"><?= e(ucfirst($c['estado'])) ?></span></td>
                    <td class="acciones">
                        <?php if ($c['estado'] === 'pendiente'): ?>
                            <form method="post" action="index.php?ruta=admin_estado">
                                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                <input type="hidden" name="estado" value="confirmada">
                                <input type="hidden" name="fecha" value="<?= e($fecha) ?>">
                                <input type="hidden" name="filtro_estado" value="<?= e($estado) ?>">
                                <button type="submit" class="boton-chico verde">Confirmar</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($c['estado'] !== 'cancelada'): ?>
                            <form method="post" action="index.php?ruta=admin_estado"
                                  onsubmit="return confirm('¿Cancelar esta cita?');">
                                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                <input type="hidden" name="estado" value="cancelada">
                                <input type="hidden" name="fecha" value="<?= e($fecha) ?>">
                                <input type="hidden" name="filtro_estado" value="<?= e($estado) ?>">
                                <button type="submit" class="boton-chico">Cancelar</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</section>