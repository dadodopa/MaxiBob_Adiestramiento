<div class="auth-panel login-panel">
    <?php if (!empty($errorPerfil)): ?>
        <p class="form-error" role="alert"><?= htmlspecialchars($errorPerfil, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (isset($perfil, $_SESSION['csrf_contrasena'])): ?>
        <form class="form" method="post" action="?pagina=cambiar-contrasena">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_contrasena'], ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-field">
                <label class="form-label" for="contrasena-actual">Contraseña actual</label>
                <input class="form-input" id="contrasena-actual" name="contrasena_actual" type="password"
                    autocomplete="current-password" required>
            </div>
            <div class="form-field">
                <label class="form-label" for="contrasena-nueva">Nueva contraseña</label>
                <input class="form-input" id="contrasena-nueva" name="contrasena_nueva" type="password"
                    autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="ayuda-contrasena" required>
                <small class="form-help" id="ayuda-contrasena">Mínimo 8 caracteres.</small>
            </div>
            <div class="form-field">
                <label class="form-label" for="confirmar-contrasena">Repetir nueva contraseña</label>
                <input class="form-input" id="confirmar-contrasena" name="confirmar_contrasena" type="password"
                    autocomplete="new-password" minlength="8" maxlength="72" required>
            </div>
            <label hidden>
                <input type="checkbox" data-mostrar-contrasena
                    aria-controls="contrasena-actual contrasena-nueva confirmar-contrasena">
                Mostrar contraseñas
            </label>
            <button class="btn btn--primary" type="submit">Guardar contraseña</button>
            <a href="?pagina=perfil">Cancelar</a>
        </form>
    <?php endif; ?>
</div>
