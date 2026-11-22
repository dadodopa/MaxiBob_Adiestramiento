<?php if (!isset($_SESSION['usuario_id'])): ?>
    <div class="empty-state">
        <p>Inicia sesión para ver tus perros.</p>
        <a class="btn btn--primary" href="?pagina=login">Iniciar sesión</a>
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
            <article class="pet-card">
                <img class="pet-card__icon" src="assets/icons/verde/dog.svg" width="56" height="56" alt="">
                <div class="pet-card__body">
                    <h2 class="pet-card__name"><?= htmlspecialchars($perro->nombre, ENT_QUOTES, 'UTF-8') ?></h2>
                    <?php if ($perro->raza !== null && $perro->raza !== ''): ?>
                        <p class="pet-card__breed"><?= htmlspecialchars($perro->raza, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                    <?php if ($perro->fechaNacimiento !== null): ?>
                        <p class="pet-card__breed">
                            Nació el <time datetime="<?= htmlspecialchars($perro->fechaNacimiento, ENT_QUOTES, 'UTF-8') ?>"><?= (new DateTimeImmutable($perro->fechaNacimiento))->format('d/m/Y') ?></time>
                        </p>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
