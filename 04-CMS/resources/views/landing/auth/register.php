<section class="auth panel">
    <img class="auth__brand" src="../img/logo.webp" alt="MobiKit" />
    <h1 class="page__title">Crear cuenta</h1>
    <p class="page__subtitle mb-2">Compra más rápido y sigue tus pedidos.</p>
    <?php post_validarRegistro(); ?>
    <form class="auth__form" method="post">
        <div class="field">
            <label class="field__label" for="nombres">Nombres</label>
            <input class="field__input" id="nombres" name="nombres" />
            <div class="alerta exito"></div>
        </div>
        <div class="field">
            <label class="field__label" for="apellidos">Apellidos</label>
            <input class="field__input" id="apellidos" name="apellidos" />
        </div>
        <div class="field">
            <label class="field__label" for="email">Correo electrónico</label>
            <input class="field__input" id="email" type="email" name="email" />
        </div>
        <div class="field">
            <label class="field__label" for="password">Contraseña</label>
            <input class="field__input" id="password" type="password" name="password" />
        </div>
        <div class="field">
            <label class="field__label" for="confirmar_password">Confirma tu Contraseña</label>
            <input class="field__input" id="confirmar_password" type="password" name="confirmar_password" />
        </div>
        <button class="btn btn-secondary" type="submit">Registrarme</button>
    </form>
    <p class="auth__footer">¿Ya tienes cuenta? <a href="/auth/login">Inicia sesión</a></p>
</section>