<section class="formulario">
    <h2>Crear cuenta</h2>

    <?php foreach ($errores as $mensaje): ?>
        <p class="alerta"><?= e($mensaje) ?></p>
    <?php endforeach; ?>

    <form method="post" action="index.php?ruta=registro">
        <label>Nombres
            <input type="text" name="nombres" value="<?= e($datos['nombres']) ?>" required>
        </label>
        <label>Apellidos
            <input type="text" name="apellidos" value="<?= e($datos['apellidos']) ?>" required>
        </label>
        <label>Teléfono
            <input type="text" name="telefono" value="<?= e($datos['telefono']) ?>">
        </label>
        <label>Correo electrónico
            <input type="email" name="email" value="<?= e($datos['email']) ?>" required>
        </label>
        <label>Contraseña
            <input type="password" name="password" required>
        </label>
        <label>Confirmar contraseña
            <input type="password" name="confirmar" required>
        </label>
        <button type="submit">Registrarme</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="index.php?ruta=login">Inicia sesión</a></p>
</section>