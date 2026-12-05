<?php
$escapar = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<?php if (!isset($_SESSION['usuario_id'])): ?>
    <div class="empty-state">
        <p>Inicia sesión para ver tus perros.</p>
        <a class="btn btn--primary" href="?pagina=login">Iniciar sesión</a>
    </div>
<?php elseif (!$esDueno): ?>
    <div class="empty-state">
        <p>Esta sección está disponible para cuentas de dueño.</p>
    </div>
<?php elseif ($perros === null): ?>
    <div class="empty-state">
        <p role="alert">No hemos podido cargar tus perros. Inténtalo de nuevo más tarde.</p>
    </div>
<?php elseif ($perros === []): ?>
    <div class="empty-state">
        <p>Todavía no tienes perros registrados.</p>
    </div>
<?php else: ?>
    <div class="pet-grid">
        <?php foreach ($perros as $perro): ?>
            <article class="pet-card" id="perro-<?= $perro->id ?>" tabindex="-1">
                <img class="pet-card__icon" src="assets/icons/verde/dog.svg" width="56" height="56" alt="">
                <div class="pet-card__body">
                    <h2 class="pet-card__name"><?= $escapar($perro->nombre) ?></h2>
                    <?php if ($perro->raza !== null && $perro->raza !== ''): ?>
                        <p class="pet-card__breed"><?= $escapar($perro->raza) ?></p>
                    <?php endif; ?>
                    <?php if ($perro->fechaNacimiento !== null): ?>
                        <p class="pet-card__breed">
                            Nació el <time datetime="<?= $escapar($perro->fechaNacimiento) ?>"><?= (new DateTimeImmutable($perro->fechaNacimiento))->format('d/m/Y') ?></time>
                        </p>
                    <?php endif; ?>
                    <?php if ($perro->id === $perroCreadoId): ?>
                        <span class="form-help" role="status">Perro guardado.</span>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($esDueno): ?>
    <a class="btn btn--primary mt-4" href="?pagina=mis-perros&amp;accion=crear">Crear un nuevo perro</a>
<?php endif; ?>
