<?php if (isset($errorCancelarReserva)): ?>
    <p class="alert alert--error" role="alert"><?= htmlspecialchars($errorCancelarReserva, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if ($errorMisReservas): ?>
    <p class="empty-state" role="alert">No hemos podido cargar tus reservas. Inténtalo más tarde.</p>
<?php elseif (!isset($_SESSION['usuario_id'])): ?>
    <p><a href="?pagina=login">Inicia sesión</a> para consultar tus reservas.</p>
<?php elseif ($misReservas === null): ?>
    <p>Esta sección está disponible para cuentas de propietario.</p>
<?php elseif ($misReservas === []): ?>
    <div class="empty-state">
        <p>Todavía no tienes reservas.</p>
        <a class="btn btn--primary" href="?pagina=servicios">Buscar adiestradores</a>
    </div>
<?php else: ?>
    <?php
    $escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    ?>
    <?php if ($reservaGuardada): ?>
        <p class="alert alert--success" role="status">Reserva guardada.</p>
    <?php endif; ?>
    <?php if ($reservaCancelada): ?>
        <p class="alert alert--success" role="status">Reserva cancelada.</p>
    <?php endif; ?>
    <div class="service-grid">
        <?php foreach ($misReservas as $reserva): ?>
            <article class="service-card">
                <h2 class="service-card__title"><?= $escapar($reserva['servicio']) ?></h2>
                <p class="service-card__description">Perro: <?= $escapar($reserva['perro']) ?> · Adiestrador: <?= $escapar($reserva['adiestrador']) ?></p>
                <?php $inicio = new DateTimeImmutable($reserva['fecha_inicio']); ?>
                <time datetime="<?= $inicio->format('Y-m-d\TH:i:s') ?>"><?= $inicio->format('d/m/Y · H:i') ?></time>
                <div class="service-card__meta">
                    <span><?= $escapar(ucfirst($reserva['estado'])) ?></span>
                    <span class="price"><?= number_format((float) $reserva['precio_acordado'], 2, ',', '.') ?> €</span>
                </div>
                <?php if ($reserva['cancelable']): ?>
                    <details>
                        <summary class="btn btn--outline btn--sm">Cancelar reserva</summary>
                        <form class="form-actions" method="post" action="?pagina=mis-reservas">
                            <input type="hidden" name="accion" value="cancelarReserva">
                            <input type="hidden" name="reserva_id" value="<?= (int) $reserva['id'] ?>">
                            <input type="hidden" name="csrf" value="<?= $escapar($_SESSION['csrf_cancelar_reserva']) ?>">
                            <button class="btn btn--danger btn--sm" type="submit">Confirmar cancelación</button>
                        </form>
                    </details>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
