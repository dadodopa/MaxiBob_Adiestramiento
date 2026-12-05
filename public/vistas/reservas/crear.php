<?php if ($datosReserva === null): ?>
    <div class="empty-state">
        <p>Servicio no disponible</p>
    </div>
<?php else: ?>
    <?php
    $servicioReserva = $datosReserva['servicio'];
    $escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    ?>
    <article class="service-card">
        <h2 class="service-card__title"><?= $escapar($servicioReserva['nombre']) ?></h2>
        <p class="service-card__description"><?= $escapar($servicioReserva['adiestrador']) ?></p>
        <div class="service-card__meta">
            <span><?= (int) $servicioReserva['duracion_minutos'] ?> min</span>
            <span class="price"><?= number_format((float) $servicioReserva['precio'], 2, ',', '.') ?> €</span>
        </div>
    </article>
    <?php if (isset($datosReserva['error'])): ?>
        <p class="alert alert--error mt-4" role="alert"><?= $escapar($datosReserva['error']) ?></p>
    <?php endif; ?>
    <?php if ($datosReserva['perros'] !== null): ?>
        <section class="booking-section mt-4" aria-labelledby="disponibilidad-titulo">
            <h2 class="booking-section__title" id="disponibilidad-titulo">Disponibilidad</h2>
            <form class="form" method="get" action="./">
                <input type="hidden" name="pagina" value="servicios">
                <input type="hidden" name="accion" value="nuevaReserva">
                <input type="hidden" name="servicio_id" value="<?= (int) $servicioReserva['id'] ?>">
                <div class="form-row">
                    <div class="form-field">
                        <label class="form-label" for="reserva-fecha">Fecha</label>
                        <select class="form-select" id="reserva-fecha" name="fecha" required>
                            <?php foreach ($datosReserva['dias'] as $fecha => $horas): ?>
                                <option value="<?= $fecha ?>" <?= $fecha === $datosReserva['fecha'] ? 'selected' : '' ?>>
                                    <?= (new DateTimeImmutable($fecha))->format('d/m/Y') ?> · <?= $horas === [] ? 'Sin huecos' : count($horas) . (count($horas) === 1 ? ' hueco libre' : ' huecos libres') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div><button class="btn btn--secondary" type="submit">Ver horas</button></div>
            </form>
        </section>
        <section class="booking-section mt-4" aria-labelledby="reserva-titulo">
            <h2 class="booking-section__title" id="reserva-titulo">
                Perro y hora del <?= (new DateTimeImmutable($datosReserva['fecha']))->format('d/m/Y') ?>
            </h2>
            <form class="form" method="post" action="?pagina=servicios&amp;accion=nuevaReserva&amp;servicio_id=<?= (int) $servicioReserva['id'] ?>">
                <input type="hidden" name="csrf" value="<?= $escapar($_SESSION['csrf_reserva']) ?>">
                <input type="hidden" name="fecha" value="<?= $datosReserva['fecha'] ?>">
                <div class="form-row">
                    <?php if ($datosReserva['perros'] !== []): ?>
                        <div class="form-field">
                            <label class="form-label" for="reserva-perro">Perro</label>
                            <select class="form-select" id="reserva-perro" name="perro_id" required>
                                <option value="">Selecciona tu perro</option>
                                <?php foreach ($datosReserva['perros'] as $perro): ?>
                                    <option value="<?= $perro->id ?>" <?= $perro->id === $datosReserva['perroId'] ? 'selected' : '' ?>><?= $escapar($perro->nombre) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php else: ?>
                        <div class="form-field">
                            <p>Todavía no tienes perros registrados. <a href="?pagina=mis-perros&amp;accion=crear">Añadir perro</a></p>
                        </div>
                    <?php endif; ?>
                    <?php if ($datosReserva['horas'] === []): ?>
                        <p>No hay horas libres para esta fecha.</p>
                    <?php else: ?>
                        <div class="form-field">
                            <label class="form-label" for="reserva-hora">Hora libre</label>
                            <select class="form-select" name="hora" id="reserva-hora" required>
                                <option value="">Selecciona una hora</option>
                                <?php foreach ($datosReserva['horas'] as $hora): ?>
                                    <option value="<?= $hora ?>"><?= $hora ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if ($datosReserva['perros'] !== [] && $datosReserva['horas'] !== []): ?>
                    <div><button class="btn btn--primary" type="submit">Confirmar reserva</button></div>
                <?php endif; ?>
            </form>
        </section>
    <?php elseif (!isset($_SESSION['usuario_id'])): ?>
        <p class="mt-4"><a href="?pagina=login">Inicia sesión</a> para consultar las horas libres y elegir a tu perro.</p>
    <?php endif; ?>
<?php endif; ?>
