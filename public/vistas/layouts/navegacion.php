<?php
$sesionIniciada = isset($_SESSION['usuario_id'], $_SESSION['usuario_nombre']);

if ($sesionIniciada) {
    $rolUsuario = $_SESSION['usuario_rol'] ?? null;
    $rutasMenu = match ($rolUsuario) {
        'dueno' => ['inicio', 'servicios', 'cuestionario', 'mis-reservas', 'mis-perros'],
        'adiestrador' => ['clientes', 'clases'],
        default => ['inicio'],
    };

    $nombreCuenta = $_SESSION['usuario_nombre'];
    $partesNombre = preg_split('/\s+/u', $nombreCuenta, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $iniciales = mb_substr($partesNombre[0] ?? '', 0, 1, 'UTF-8');
    if (count($partesNombre) > 1) {
        $iniciales .= mb_substr(end($partesNombre), 0, 1, 'UTF-8');
    }
    $iniciales = mb_strtoupper($iniciales ?: '?', 'UTF-8');
    $rolCuenta = match ($rolUsuario) {
        'adiestrador' => 'Adiestrador',
        'dueno' => 'Dueño',
        default => null,
    };
} else {
    $rutasMenu = ['inicio', 'login', 'registro'];
}
?>
<nav aria-label="Navegación principal">
    <ul class="nav-menu">
        <?php foreach ($rutasMenu as $clave): ?>
            <li>
                <a class="nav-link" href="<?= $clave === 'inicio' ? './' : '?pagina=' . rawurlencode($clave) ?>"
                    <?= $clave === $pagina ? 'aria-current="page"' : '' ?>>
                    <?= htmlspecialchars($rutas[$clave][0], ENT_QUOTES, 'UTF-8') ?>
                </a>
            </li>
        <?php endforeach; ?>
        <?php if ($sesionIniciada): ?>
            <li>
                <details class="nav-account-menu">
                    <summary class="nav-account">
                        <span class="avatar nav-account__initials" aria-hidden="true">
                            <?= htmlspecialchars($iniciales, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <span class="nav-account__details">
                            <span><?= htmlspecialchars($nombreCuenta, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                            <?php if ($rolCuenta !== null): ?>
                                <small class="nav-account__role"><?= $rolCuenta ?></small>
                            <?php endif; ?>
                        </span>
                        <img class="nav-account__chevron" src="assets/icons/blanco/chevron-down.svg" alt="">
                    </summary>
                    <div class="nav-account-menu__panel">
                        <a class="nav-account-menu__item" href="?pagina=perfil" <?= $pagina === 'perfil' ? 'aria-current="page"' : '' ?>>
                            <img src="assets/icons/verde/user-round.svg" alt="">
                            Ver perfil
                        </a>
                        <a class="nav-account-menu__item" href="?pagina=editar-perfil" <?= $pagina === 'editar-perfil' ? 'aria-current="page"' : '' ?>>
                            <img src="assets/icons/verde/pencil.svg" alt="">
                            Editar perfil
                        </a>
                        <form method="post" action="./">
                            <input type="hidden" name="accion" value="cerrar-sesion">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_logout'], ENT_QUOTES, 'UTF-8') ?>">
                            <button class="nav-account-menu__item" type="submit">
                                <img src="assets/icons/verde/log-out.svg" alt="">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </details>
            </li>
        <?php endif; ?>
    </ul>
</nav>
