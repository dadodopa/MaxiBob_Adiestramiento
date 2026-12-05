<p class="page-description">Consulta las sesiones de adiestramiento disponibles, su duración y su precio.</p>

<?php if ($servicios !== null): ?>
    <?php $escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
    <form class="booking-section form mb-4" method="get" action="./" role="search" aria-label="Buscar servicios de adiestramiento">
        <input type="hidden" name="pagina" value="servicios">
        <div class="form-row">
            <div class="form-field">
                <label class="form-label" for="buscar-servicio">Nombre de la clase o del adiestrador</label>
                <input class="form-input" id="buscar-servicio" type="search" name="buscar" maxlength="120" value="<?= $escapar($busquedaServicios) ?>">
            </div>
            <div class="form-field">
                <label class="form-label" for="provincia-servicio">Provincia</label>
                <select class="form-select" id="provincia-servicio" name="provincia">
                    <option value="">Todas las provincias</option>
                    <?php foreach ($provinciasServicios as $provincia): ?>
                        <option value="<?= $escapar($provincia) ?>" <?= $provincia === $provinciaServicios ? 'selected' : '' ?>><?= $escapar($provincia) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="hero-actions">
            <button class="btn btn--primary" type="submit">Buscar</button>
            <?php if ($busquedaServicios !== '' || $provinciaServicios !== ''): ?>
                <a class="btn btn--secondary" href="?pagina=servicios">Limpiar filtros</a>
            <?php endif; ?>
        </div>
    </form>
<?php endif; ?>

<?php if ($servicios === null): ?>
    <div class="empty-state">
        <p role="alert">No hemos podido cargar los servicios. Inténtalo de nuevo más tarde.</p>
    </div>
<?php elseif ($servicios === []): ?>
    <div class="empty-state">
        <p><?= $busquedaServicios !== '' || $provinciaServicios !== '' ? 'No hay resultados para estos filtros.' : 'Todavía no hay servicios disponibles.' ?></p>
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
                            <?php if (!empty($servicio['provincia']) && $servicio['provincia'] !== $servicio['ciudad']): ?>
                                · <?= $escapar($servicio['provincia']) ?>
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
                <div class="service-card__footer">
                    <a class="btn btn--primary" href="?pagina=servicios&amp;accion=nuevaReserva&amp;servicio_id=<?= (int) $servicio['id'] ?>">Reservar</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
