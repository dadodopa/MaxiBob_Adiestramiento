<?php
$sesionIniciada = isset($_SESSION['usuario_id'], $_SESSION['usuario_nombre']);

if ($sesionIniciada) {
    $nombreCuenta = $_SESSION['usuario_nombre'];
    $partesNombre = preg_split('/\s+/u', $nombreCuenta, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $iniciales = mb_substr($partesNombre[0] ?? '', 0, 1, 'UTF-8');
    if (count($partesNombre) > 1) {
        $iniciales .= mb_substr(end($partesNombre), 0, 1, 'UTF-8');
    }
    $iniciales = mb_strtoupper($iniciales ?: '?', 'UTF-8');
    $rolCuenta = match ($_SESSION['usuario_rol'] ?? null) {
        'adiestrador' => 'Adiestrador',
        'dueno' => 'Dueño',
        default => null,
    };
}
?>
<nav aria-label="Navegación principal">
    <ul class="nav-menu">
        <?php foreach ($rutas as $clave => [$etiqueta]): ?>
            <?php if ($sesionIniciada && in_array($clave, ['login', 'registro'], true)) continue; ?>
            <li>
                <a class="nav-link" href="<?= $clave === 'inicio' ? './' : '?pagina=' . rawurlencode($clave) ?>"
                    <?= $clave === $pagina ? 'aria-current="page"' : '' ?>>
                    <?= htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8') ?>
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
                    <form class="nav-account-menu__panel" method="post" action="./">
                        <input type="hidden" name="accion" value="cerrar-sesion">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_logout'], ENT_QUOTES, 'UTF-8') ?>">
                        <button class="nav-account-menu__logout" type="submit">
                            <img src="assets/icons/verde/log-out.svg" alt="">
                            Cerrar sesión
                        </button>
                    </form>
                </details>
            </li>
        <?php endif; ?>
    </ul>
</nav>
