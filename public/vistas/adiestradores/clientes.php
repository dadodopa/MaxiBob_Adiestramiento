<?php if ($errorClientes): ?>
    <p class="empty-state" role="alert">No hemos podido cargar tus clientes. Inténtalo más tarde.</p>
<?php elseif (!isset($_SESSION['usuario_id'])): ?>
    <p><a href="?pagina=login">Inicia sesión</a> para consultar tus clientes.</p>
<?php elseif ($clientes === null): ?>
    <p>Esta sección está disponible para cuentas de adiestrador.</p>
<?php elseif ($clientes === []): ?>
    <p class="empty-state">Todavía no tienes clientes con reservas.</p>
<?php else: ?>
    <?php $escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
    <div class="dashboard-main">
        <?php foreach ($clientes as $cliente): ?>
            <section class="dashboard-card">
                <div class="dashboard-card__header">
                    <h2 class="dashboard-card__title"><?= $escapar($cliente['nombre']) ?></h2>
                </div>
                <ul class="reservation-list">
                    <?php foreach ($cliente['clases'] as $clase): ?>
                        <?php
                        $inicio = new DateTimeImmutable($clase['fecha_inicio']);
                        $fin = new DateTimeImmutable($clase['fecha_fin']);
                        ?>
                        <li class="reservation-item">
                            <span class="reservation-item__person">
                                <strong><?= $escapar($clase['servicio']) ?></strong>
                                Perro: <?= $escapar($clase['perro']) ?>
                            </span>
                            <span class="reservation-item__detail">
                                <time datetime="<?= $inicio->format('Y-m-d\TH:i:s') ?>"><?= $inicio->format('d/m/Y · H:i') ?></time>–<time datetime="<?= $fin->format('Y-m-d\TH:i:s') ?>"><?= $fin->format('H:i') ?></time>
                            </span>
                            <span class="reservation-item__status"><?= $escapar(ucfirst($clase['estado'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
