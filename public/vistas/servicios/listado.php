<p class="page-description">Consulta las sesiones de adiestramiento disponibles, su duración y su precio.</p>

<?php if ($servicios === null): ?>
    <div class="empty-state">
        <p role="alert">No hemos podido cargar los servicios. Inténtalo de nuevo más tarde.</p>
    </div>
<?php elseif ($servicios === []): ?>
    <div class="empty-state">
        <p>Todavía no hay servicios disponibles.</p>
    </div>
<?php else: ?>
    <div class="service-grid">
        <?php foreach ($servicios as $servicio): ?>
            <article class="service-card">
                <div class="service-card__main">
                    <div class="service-card__icon">
                        <img src="assets/icons/verde/paw-print.svg" width="44" height="44" alt="">
                    </div>
                    <div class="service-card__content">
                        <h2 class="service-card__title"><?= htmlspecialchars($servicio['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="service-card__description">
                            <?= htmlspecialchars($servicio['adiestrador'], ENT_QUOTES, 'UTF-8') ?>
                            <?php if (!empty($servicio['ciudad'])): ?>
                                · <?= htmlspecialchars($servicio['ciudad'], ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                <?php if (!empty($servicio['descripcion'])): ?>
                    <p class="service-card__description"><?= htmlspecialchars($servicio['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <div class="service-card__meta">
                    <span><?= (int) $servicio['duracion_minutos'] ?> min</span>
                    <span class="price"><?= number_format((float) $servicio['precio'], 2, ',', '.') ?> €</span>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
