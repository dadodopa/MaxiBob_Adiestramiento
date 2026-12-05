<?php
$escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<div class="auth-panel login-panel">
    <?php if ($errorPerfil !== null): ?>
        <p class="form-error" role="alert"><?= $escapar($errorPerfil) ?></p>
    <?php else: ?>
        <?php if ($perfilGuardado): ?>
            <p role="status">Perfil actualizado.</p>
        <?php endif; ?>
        <?php if ($contrasenaGuardada): ?>
            <p role="status">Contraseña actualizada.</p>
        <?php endif; ?>
        <dl class="form perfil-datos">
            <div class="form-field">
                <dt class="form-label">Nombre</dt>
                <dd><?= $escapar($perfil->nombre) ?></dd>
            </div>
            <div class="form-field">
                <dt class="form-label">Correo electrónico</dt>
                <dd><?= $escapar($perfil->email) ?></dd>
            </div>
            <div class="form-field">
                <dt class="form-label">Tipo de cuenta</dt>
                <dd><?= $perfil->rol === 'adiestrador' ? 'Adiestrador' : 'Dueño' ?></dd>
            </div>
            <div class="form-field">
                <dt class="form-label">Ciudad</dt>
                <dd><?= $escapar($perfil->ciudad ?: 'Sin indicar') ?></dd>
            </div>
            <div class="form-field">
                <dt class="form-label">Provincia</dt>
                <dd><?= $escapar($perfil->provincia ?: 'Sin indicar') ?></dd>
            </div>
        </dl>
        <div class="form-actions">
            <a class="btn btn--primary" href="?pagina=editar-perfil">Editar perfil</a>
            <a class="btn btn--outline" href="?pagina=cambiar-contrasena">Cambiar contraseña</a>
        </div>
    <?php endif; ?>
</div>
