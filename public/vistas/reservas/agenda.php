<?php if ($errorAgendaClases): ?>
    <p class="empty-state" role="alert">No hemos podido cargar las clases. Inténtalo más tarde.</p>
<?php elseif (!isset($_SESSION['usuario_id'])): ?>
    <p><a href="?pagina=login">Inicia sesión</a> para consultar tus clases.</p>
<?php elseif ($agendaClases === null): ?>
    <p>Esta sección está disponible para cuentas de adiestrador.</p>
<?php else: ?>
    <?php
    $escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $esSemana = $agendaClases['esSemana'];
    $nombresDias = [1 => 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
    ?>
    <section class="booking-section" aria-labelledby="mis-clases-titulo">
        <div class="dashboard-card__header">
            <h2 class="dashboard-card__title" id="mis-clases-titulo">Mis clases</h2>
            <a class="btn btn--primary" href="?pagina=clases&amp;accion=nuevaClase">Nueva clase</a>
        </div>
        <?php if ($claseGuardada): ?>
            <p class="alert alert--success" role="status">Clase guardada.</p>
        <?php endif; ?>
        <?php if ($claseBorrada): ?>
            <p class="alert alert--success" role="status">Clase borrada.</p>
        <?php endif; ?>
        <?php if ($errorBorrarClase !== null): ?>
            <p class="alert alert--error" role="alert"><?= $escapar($errorBorrarClase) ?></p>
        <?php endif; ?>
        <?php if ($misClases === []): ?>
            <p>Todavía no has creado ninguna clase.</p>
        <?php else: ?>
            <ul class="form">
                <?php foreach ($misClases as $servicio): ?>
                    <li>
                        <strong><?= $escapar($servicio['nombre']) ?></strong>
                        · <?= number_format((float) $servicio['precio'], 2, ',', '.') ?> €
                        · <?= (int) $servicio['duracion_minutos'] ?> min
                        <div class="form-actions">
                            <a class="btn btn--secondary btn--sm" href="?pagina=clases&amp;accion=editarClase&amp;servicio_id=<?= (int) $servicio['id'] ?>">Editar</a>
                            <details>
                                <summary class="btn btn--outline btn--sm">Borrar</summary>
                                <form class="form" method="post" action="?pagina=clases">
                                    <input type="hidden" name="accion" value="borrarClase">
                                    <input type="hidden" name="servicio_id" value="<?= (int) $servicio['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= $escapar($_SESSION['csrf_gestion_clases']) ?>">
                                    <p class="form-help mt-4">La clase dejará de aceptar reservas. Las reservas existentes seguirán en la agenda.</p>
                                    <div><button class="btn btn--danger btn--sm" type="submit">Confirmar borrado</button></div>
                                </form>
                            </details>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
    <section class="booking-section mt-4" aria-labelledby="clases-fecha-titulo">
        <h2 class="booking-section__title" id="clases-fecha-titulo">Agenda</h2>
        <nav class="hero-actions mb-4" aria-label="Periodo de la agenda">
            <a class="btn <?= $esSemana ? 'btn--secondary' : 'btn--primary' ?>" href="?pagina=clases"
                <?= !$esSemana ? 'aria-current="page"' : '' ?>>Día</a>
            <a class="btn <?= $esSemana ? 'btn--primary' : 'btn--secondary' ?>" href="?pagina=clases&amp;periodo=semana"
                <?= $esSemana ? 'aria-current="page"' : '' ?>>Semana</a>
        </nav>
        <form class="form" method="get" action="./">
            <input type="hidden" name="pagina" value="clases">
            <?php if ($esSemana): ?>
                <input type="hidden" name="periodo" value="semana">
            <?php endif; ?>
            <div class="form-row">
                <div class="form-field">
                    <?php if ($esSemana): ?>
                        <label class="form-label" for="clases-semana">Semana</label>
                        <select class="form-select" id="clases-semana" name="semana">
                            <?php foreach ($agendaClases['semanas'] as $fechaLunes => $lunes): ?>
                                <option value="<?= $escapar($fechaLunes) ?>" <?= $fechaLunes === $agendaClases['fecha'] ? 'selected' : '' ?>>
                                    <?= $lunes->format('d/m/Y') ?> – <?= $lunes->modify('+4 days')->format('d/m/Y') ?><?= $fechaLunes === $agendaClases['semanaActual'] ? ' (Semana actual)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <label class="form-label" for="clases-fecha">Fecha</label>
                        <input class="form-input" id="clases-fecha" name="fecha" type="date" value="<?= $escapar($agendaClases['fecha']) ?>" required>
                    <?php endif; ?>
                </div>
            </div>
            <div><button class="btn btn--primary" type="submit">Ver clases</button></div>
        </form>
    </section>
    <?php if ($claseConfirmada): ?>
        <p class="alert alert--success mt-4" role="status">Reserva confirmada.</p>
    <?php endif; ?>
    <?php if ($agendaClases['error'] !== null): ?>
        <p class="alert alert--error mt-4" role="alert"><?= $escapar($agendaClases['error']) ?></p>
    <?php endif; ?>
    <?php if (!$esSemana && $agendaClases['valida'] && !array_filter($agendaClases['dias'])): ?>
        <p class="empty-state mt-4">No tienes clases para esta fecha.</p>
    <?php elseif ($agendaClases['valida']): ?>
        <div class="table-scroll mt-4">
            <table class="data-table" aria-label="<?= $esSemana ? 'Clases de la semana seleccionada' : 'Clases del día seleccionado' ?>">
                <thead>
                    <tr>
                        <th scope="col">Hora</th>
                        <th scope="col">Servicio</th>
                        <th scope="col">Cliente</th>
                        <th scope="col">Perro</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <?php foreach ($agendaClases['dias'] as $fecha => $clasesDelDia): ?>
                    <tbody>
                    <?php if ($esSemana): ?>
                        <?php $dia = new DateTimeImmutable($fecha); ?>
                        <tr><th scope="rowgroup" colspan="6"><?= $nombresDias[(int) $dia->format('N')] ?> <?= $dia->format('d/m/Y') ?></th></tr>
                        <?php if ($clasesDelDia === []): ?>
                            <tr><td colspan="6">Sin clases</td></tr>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php foreach ($clasesDelDia as $clase): ?>
                        <?php
                        $inicio = new DateTimeImmutable($clase['fecha_inicio']);
                        $fin = new DateTimeImmutable($clase['fecha_fin']);
                        ?>
                        <tr>
                            <td><time datetime="<?= $inicio->format('Y-m-d\TH:i:s') ?>"><?= $inicio->format('H:i') ?></time>–<time datetime="<?= $fin->format('Y-m-d\TH:i:s') ?>"><?= $fin->format('H:i') ?></time></td>
                            <td><?= $escapar($clase['servicio']) ?></td>
                            <td><?= $escapar($clase['cliente']) ?></td>
                            <td><?= $escapar($clase['perro']) ?></td>
                            <td><?= $escapar(ucfirst($clase['estado'])) ?></td>
                            <td>
                                <?php if ($clase['estado'] === 'pendiente'): ?>
                                    <form method="post" action="<?= $escapar($agendaClases['url']) ?>">
                                        <input type="hidden" name="accion" value="confirmarClase">
                                        <input type="hidden" name="reserva_id" value="<?= (int) $clase['id'] ?>">
                                        <input type="hidden" name="csrf" value="<?= $escapar($_SESSION['csrf_confirmar_clase']) ?>">
                                        <button class="btn btn--secondary" type="submit">Confirmar</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
<?php endif; ?>
