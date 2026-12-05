<?php
$escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<div class="auth-panel login-panel">
    <?php if ($errorPerfil !== null): ?>
        <p class="form-error" role="alert"><?= $escapar($errorPerfil) ?></p>
    <?php endif; ?>
    <?php if (isset($camposPerfil)): ?>
        <form class="form" method="post" action="?pagina=editar-perfil">
            <input type="hidden" name="csrf" value="<?= $escapar($_SESSION['csrf_perfil']) ?>">
            <div class="form-field">
                <label class="form-label" for="nombre">Nombre</label>
                <input class="form-input" id="nombre" name="nombre" autocomplete="name"
                    maxlength="100" value="<?= $escapar($camposPerfil['nombre']) ?>" required>
            </div>
            <div class="form-field">
                <label class="form-label" for="email">Correo electrónico</label>
                <input class="form-input" id="email" name="email" type="email" autocomplete="email"
                    maxlength="150" value="<?= $escapar($camposPerfil['email']) ?>" required>
            </div>
            <div class="form-field">
                <label class="form-label" for="ciudad">Ciudad (opcional)</label>
                <input class="form-input" id="ciudad" name="ciudad" autocomplete="address-level2"
                    maxlength="100" value="<?= $escapar($camposPerfil['ciudad']) ?>">
            </div>
            <div class="form-field">
                <label class="form-label" for="provincia">Provincia (opcional)</label>
                <select class="form-select" id="provincia" name="provincia" autocomplete="address-level1">
                    <option value="">Selecciona una provincia</option>
                    <?php foreach (Usuario::PROVINCIAS as $provincia): ?>
                        <option value="<?= $escapar($provincia) ?>" <?= $camposPerfil['provincia'] === $provincia ? 'selected' : '' ?>><?= $escapar($provincia) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-field">
                <label class="form-label" for="contrasena-actual">Contraseña actual (solo para cambiar el correo)</label>
                <input class="form-input" id="contrasena-actual" name="contrasena_actual" type="password"
                    autocomplete="current-password">
            </div>
            <button class="btn btn--primary" type="submit">Guardar cambios</button>
            <a href="?pagina=perfil">Cancelar</a>
        </form>
    <?php endif; ?>
</div>
