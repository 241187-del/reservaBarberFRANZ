<section>
    <h2>Gestión de productos</h2>

    <?php if ($aviso): ?>
        <p class="aviso"><?= e($aviso) ?></p>
    <?php endif; ?>

    <table class="tabla">
        <tr>
            <th>Producto</th><th>Descripción</th><th>Precio</th>
            <th>Stock</th><th>Estado</th><th>Acciones</th>
        </tr>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= e($p['nombre']) ?></td>
                <td><?= e($p['descripcion']) ?></td>
                <td>S/ <?= number_format($p['precio'], 2) ?></td>
                <td><?= (int) $p['stock'] ?></td>
                <td>
                    <span class="estado <?= $p['activo'] ? 'confirmada' : 'cancelada' ?>">
                        <?= $p['activo'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                </td>
                <td class="acciones">
                    <a class="boton-chico oscuro enlace-boton"
                       href="index.php?ruta=admin_productos&id=<?= (int) $p['id'] ?>">Editar</a>
                    <form method="post" action="index.php?ruta=admin_producto_estado">
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <input type="hidden" name="activo" value="<?= $p['activo'] ? '0' : '1' ?>">
                        <button type="submit" class="boton-chico <?= $p['activo'] ? '' : 'verde' ?>">
                            <?= $p['activo'] ? 'Desactivar' : 'Activar' ?>
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="formulario ancho" style="margin-left: 0; margin-top: 24px;">
        <h3><?= $editarId ? 'Editar producto' : 'Agregar producto' ?></h3>

        <?php foreach ($errores as $mensaje): ?>
            <p class="alerta"><?= e($mensaje) ?></p>
        <?php endforeach; ?>

        <form method="post" action="index.php?ruta=admin_producto_guardar">
            <input type="hidden" name="id" value="<?= (int) $editarId ?>">
            <label>Nombre
                <input type="text" name="nombre" maxlength="100"
                       value="<?= e($datos['nombre']) ?>" required>
            </label>
            <label>Descripción
                <input type="text" name="descripcion" maxlength="255"
                       value="<?= e($datos['descripcion']) ?>">
            </label>
            <label>Precio (S/)
                <input type="text" name="precio" inputmode="decimal"
                       value="<?= e($datos['precio']) ?>" required>
            </label>
            <label>Stock (unidades)
                <input type="number" name="stock" min="0" max="100000"
                       value="<?= (int) $datos['stock'] ?>" required>
            </label>
            <button type="submit"><?= $editarId ? 'Guardar cambios' : 'Agregar producto' ?></button>
            <?php if ($editarId): ?>
                <p><a href="index.php?ruta=admin_productos">Cancelar edición</a></p>
            <?php endif; ?>
        </form>
    </div>
</section>