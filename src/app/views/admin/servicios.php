<section>
    <h2>Gestión de servicios</h2>

    <?php if ($aviso): ?>
        <p class="aviso"><?= e($aviso) ?></p>
    <?php endif; ?>

    <table class="tabla">
        <tr>
            <th>Servicio</th><th>Descripción</th><th>Duración</th>
            <th>Precio</th><th>Estado</th><th>Acciones</th>
        </tr>
        <?php foreach ($servicios as $s): ?>
            <tr>
                <td><?= e($s['nombre']) ?></td>
                <td><?= e($s['descripcion']) ?></td>
                <td><?= (int) $s['duracion_min'] ?> min</td>
                <td>S/ <?= number_format($s['precio'], 2) ?></td>
                <td>
                    <span class="estado <?= $s['activo'] ? 'confirmada' : 'cancelada' ?>">
                        <?= $s['activo'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                </td>
                <td class="acciones">
                    <a class="boton-chico oscuro enlace-boton"
                       href="index.php?ruta=admin_servicios&id=<?= (int) $s['id'] ?>">Editar</a>
                    <form method="post" action="index.php?ruta=admin_servicio_estado">
                        <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                        <input type="hidden" name="activo" value="<?= $s['activo'] ? '0' : '1' ?>">
                        <button type="submit" class="boton-chico <?= $s['activo'] ? '' : 'verde' ?>">
                            <?= $s['activo'] ? 'Desactivar' : 'Activar' ?>
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="formulario ancho" style="margin-left: 0; margin-top: 24px;">
        <h3><?= $editarId ? 'Editar servicio' : 'Agregar servicio' ?></h3>

        <?php foreach ($errores as $mensaje): ?>
            <p class="alerta"><?= e($mensaje) ?></p>
        <?php endforeach; ?>

        <form method="post" action="index.php?ruta=admin_servicio_guardar">
            <input type="hidden" name="id" value="<?= (int) $editarId ?>">
            <label>Nombre
                <input type="text" name="nombre" maxlength="80"
                       value="<?= e($datos['nombre']) ?>" required>
            </label>
            <label>Descripción
                <input type="text" name="descripcion" maxlength="255"
                       value="<?= e($datos['descripcion']) ?>">
            </label>
            <label>Duración (minutos)
                <input type="number" name="duracion_min" min="5" max="480"
                       value="<?= (int) $datos['duracion_min'] ?>" required>
            </label>
            <label>Precio (S/)
                <input type="text" name="precio" inputmode="decimal"
                       value="<?= e($datos['precio']) ?>" required>
            </label>
            <button type="submit"><?= $editarId ? 'Guardar cambios' : 'Agregar servicio' ?></button>
            <?php if ($editarId): ?>
                <p><a href="index.php?ruta=admin_servicios">Cancelar edición</a></p>
            <?php endif; ?>
        </form>
    </div>
</section>