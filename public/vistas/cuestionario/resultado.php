<?php if (isset($respuestasCuestionario, $recomendacionCuestionario)): ?>
    <?php $ajustes = $recomendacionCuestionario['ajustes']; ?>
    <div class="quiz">
        <section class="quiz-result" aria-labelledby="titulo-recomendacion">
            <h2 class="quiz-result__title" id="titulo-recomendacion"><?= $ajustes === [] ? 'Raza sugerida' : 'Raza a considerar' ?></h2>
            <p class="quiz-result__recommendation"><?= htmlspecialchars($recomendacionCuestionario['nombre'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><?= htmlspecialchars($recomendacionCuestionario['motivo'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php if ($ajustes !== []): ?>
                <p>Esta raza podría encajar si puedes hacer estos cambios en tu rutina.</p>
                <ul>
                    <?php foreach ($ajustes as $ajuste): ?>
                        <li><?= htmlspecialchars($ajuste, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <a href="<?= htmlspecialchars($recomendacionCuestionario['fuente'], ENT_QUOTES, 'UTF-8') ?>">Consultar la ficha de la raza</a>
        </section>
        <section class="auth-panel" aria-labelledby="titulo-respuestas">
            <h2 class="quiz-result__title" id="titulo-respuestas">Tus respuestas</h2>
            <dl class="form">
                <?php foreach (Cuestionario::PREGUNTAS as $campo => $pregunta): ?>
                    <div class="form-field">
                        <dt class="form-label"><?= htmlspecialchars($pregunta['texto'], ENT_QUOTES, 'UTF-8') ?></dt>
                        <dd><?= htmlspecialchars($pregunta['opciones'][$respuestasCuestionario[$campo]], ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
            <form class="form-actions" method="post" action="?pagina=cuestionario">
                <input type="hidden" name="accion" value="editar-respuestas">
                <?php foreach ($respuestasCuestionario as $campo => $respuesta): ?>
                    <input type="hidden" name="<?= htmlspecialchars($campo, ENT_QUOTES, 'UTF-8') ?>"
                        value="<?= htmlspecialchars($respuesta, ENT_QUOTES, 'UTF-8') ?>">
                <?php endforeach; ?>
                <button class="btn btn--outline" type="submit">Editar mis respuestas</button>
            </form>
        </section>
    </div>
<?php endif; ?>
