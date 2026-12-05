<div class="auth-panel">
    <?php if (isset($errorCuestionario)): ?>
        <p class="form-error" role="alert"><?= $errorCuestionario ?></p>
    <?php endif; ?>
    <form class="form" method="post" action="?pagina=cuestionario">
        <?php foreach (Cuestionario::PREGUNTAS as $campo => $pregunta): ?>
            <fieldset class="form-field">
                <legend class="form-label"><?= htmlspecialchars($pregunta['texto'], ENT_QUOTES, 'UTF-8') ?></legend>
                <?php foreach ($pregunta['opciones'] as $valor => $opcion): ?>
                    <label class="form-radio">
                        <input type="radio" name="<?= htmlspecialchars($campo, ENT_QUOTES, 'UTF-8') ?>"
                            value="<?= htmlspecialchars($valor, ENT_QUOTES, 'UTF-8') ?>"
                            <?= ($respuestasCuestionario[$campo] ?? null) === (string) $valor ? 'checked' : '' ?>
                            required>
                        <?= htmlspecialchars($opcion, ENT_QUOTES, 'UTF-8') ?>
                    </label>
                <?php endforeach; ?>
            </fieldset>
        <?php endforeach; ?>
        <div class="form-actions">
            <button class="btn btn--primary" type="submit">Ver recomendación</button>
        </div>
    </form>
</div>
