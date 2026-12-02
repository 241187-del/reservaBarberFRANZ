<section class="formulario">
    <h2>Iniciar sesión</h2>

    <?php if ($error): ?>
        <p class="alerta"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" action="index.php?ruta=login">
        <label>Correo electrónico
            <input type="email" name="email" required>
        </label>
        <label>Contraseña
            <input type="password" name="password" required>
        </label>
        <button type="submit">Ingresar</button>
    </form>

    <p>¿No tienes cuenta? <a href="index.php?ruta=registro">Regístrate</a></p>
</section>