<?php if (!isset($_SESSION['usuario_id'])): ?>
    <p><a href="?pagina=login">Inicia sesión</a> para gestionar tus clases.</p>
<?php elseif ($formularioClase === null): ?>
    <p>Esta sección está disponible para cuentas de adiestrador.</p>
<?php elseif ($formularioClase[0] === null): ?>
    <a class="back-link" href="?pagina=clases">Volver a Clases</a>
    <p class="alert alert--error" role="alert"><?= htmlspecialchars($formularioClase[1], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
<?php else: ?>
    <?php
    [$camposClase, $errorClase] = $formularioClase;
    $claveCsrf = $esEdicionClase ? 'csrf_gestion_clases' : 'csrf_crear_clase';
    $escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    ?>
    <a class="back-link" href="?pagina=clases">Volver a Clases</a>
    <div class="booking-section">
        <form class="form" method="post" action="<?= $escapar($urlFormularioClase) ?>">
            <input type="hidden" name="csrf" value="<?= $escapar($_SESSION[$claveCsrf]) ?>">
            <?php if ($errorClase !== null): ?>
                <p class="form-error" role="alert"><?= $escapar($errorClase) ?></p>
            <?php endif; ?>
            <div class="form-field">
                <label class="form-label" for="clase-nombre">Nombre</label>
                <input class="form-input" id="clase-nombre" name="nombre" maxlength="120" value="<?= $escapar($camposClase['nombre']) ?>" required>
            </div>
            <div class="form-field">
                <label class="form-label" for="clase-descripcion">Descripción (opcional)</label>
                <textarea class="form-textarea" id="clase-descripcion" name="descripcion" rows="3"><?= $escapar($camposClase['descripcion']) ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-field">
                    <label class="form-label" for="clase-precio">Precio (€)</label>
                    <input class="form-input" id="clase-precio" name="precio" inputmode="decimal" maxlength="11"
                        value="<?= $escapar($camposClase['precio']) ?>" required>
                </div>
                <div class="form-field">
                    <label class="form-label" for="clase-duracion">Duración (minutos)</label>
                    <input class="form-input" id="clase-duracion" name="duracion" type="number" min="1" max="65535" step="1"
                        value="<?= $escapar($camposClase['duracion']) ?>" required>
                </div>
            </div>
            <div><button class="btn btn--primary" type="submit"><?= $esEdicionClase ? 'Guardar cambios' : 'Guardar clase' ?></button></div>
        </form>
    </div>
<?php endif; ?>
