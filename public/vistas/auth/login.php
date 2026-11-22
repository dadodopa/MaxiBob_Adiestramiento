<div class="auth-panel login-panel">
    <?php if ($errorLogin !== null): ?>
        <p class="form-error" role="alert"><?= htmlspecialchars($errorLogin, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form class="form" method="post" action="?pagina=login">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_login'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-field">
            <label class="form-label" for="email">Correo electrónico</label>
            <input class="form-input" id="email" name="email" type="email" autocomplete="username"
                maxlength="150" value="<?= htmlspecialchars($emailLogin, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
        </div>
        <div class="form-field">
            <label class="form-label" for="contrasena">Contraseña</label>
            <input class="form-input" id="contrasena" name="contrasena" type="password"
                autocomplete="current-password" required>
        </div>
        <button class="btn btn--primary" type="submit">Entrar</button>
    </form>
</div>
