<?php
$escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<div class="auth-panel login-panel">
    <?php if ($errorRegistro !== null): ?>
        <p class="form-error" role="alert"><?= $escapar($errorRegistro) ?></p>
    <?php endif; ?>
    <form class="form" method="post" action="?pagina=registro">
        <input type="hidden" name="csrf" value="<?= $escapar($_SESSION['csrf_registro']) ?>">
        <div class="form-field">
            <label class="form-label" for="nombre">Nombre</label>
            <input class="form-input" id="nombre" name="nombre" autocomplete="name"
                maxlength="100" value="<?= $escapar($camposRegistro['nombre']) ?>" required>
        </div>
        <div class="form-field">
            <label class="form-label" for="email">Correo electrónico</label>
            <input class="form-input" id="email" name="email" type="email" autocomplete="email"
                maxlength="150" value="<?= $escapar($camposRegistro['email']) ?>" required>
        </div>
        <div class="form-field">
            <label class="form-label" for="contrasena">Contraseña</label>
            <input class="form-input" id="contrasena" name="contrasena" type="password"
                autocomplete="new-password" minlength="8" maxlength="72" required>
            <label hidden>
                <input type="checkbox" data-mostrar-contrasena aria-controls="contrasena confirmar-contrasena">
                Mostrar contraseñas
            </label>
        </div>
        <div class="form-field">
            <label class="form-label" for="confirmar-contrasena">Repetir contraseña</label>
            <input class="form-input" id="confirmar-contrasena" name="confirmar_contrasena" type="password"
                autocomplete="new-password" minlength="8" maxlength="72" required>
        </div>
        <fieldset class="form-field">
            <legend class="form-label">Tipo de cuenta</legend>
            <label>
                <input type="radio" name="rol" value="dueno" <?= $camposRegistro['rol'] === 'dueno' ? 'checked' : '' ?> required>
                Tengo o quiero un perro
            </label>
            <label>
                <input type="radio" name="rol" value="adiestrador" <?= $camposRegistro['rol'] === 'adiestrador' ? 'checked' : '' ?>>
                Soy adiestrador
            </label>
        </fieldset>
        <div class="form-field">
            <label class="form-label" for="ciudad">Ciudad (opcional)</label>
            <input class="form-input" id="ciudad" name="ciudad" autocomplete="address-level2"
                maxlength="100" value="<?= $escapar($camposRegistro['ciudad']) ?>">
        </div>
        <div class="form-field">
            <label class="form-label" for="provincia">Provincia (opcional)</label>
            <select class="form-select" id="provincia" name="provincia" autocomplete="address-level1">
                <option value="">Selecciona una provincia</option>
                <?php foreach (Usuario::PROVINCIAS as $provincia): ?>
                    <option value="<?= $escapar($provincia) ?>" <?= $camposRegistro['provincia'] === $provincia ? 'selected' : '' ?>><?= $escapar($provincia) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn--primary" type="submit">Crear cuenta</button>
        <a href="?pagina=login">Ya tengo cuenta</a>
    </form>
</div>
