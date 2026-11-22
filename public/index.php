<?php

declare(strict_types=1);

session_start();
require_once __DIR__ . '/../app/bootstrap.php';

$errorDelServidor = ($_SERVER['REDIRECT_STATUS'] ?? '') === '404';

if (!$errorDelServidor && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['accion'] ?? null) === 'cerrar-sesion') {
    $token = $_POST['csrf'] ?? null;
    if (!isset($_SESSION['usuario_id'], $_SESSION['csrf_logout'])
        || !is_string($token) || !hash_equals($_SESSION['csrf_logout'], $token)) {
        http_response_code(403);
        exit('No se pudo cerrar la sesión. Recarga la página y vuelve a intentarlo.');
    }

    $_SESSION = [];
    session_destroy();
    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $cookie['path'],
            'domain' => $cookie['domain'],
            'secure' => $cookie['secure'],
            'httponly' => $cookie['httponly'],
            'samesite' => $cookie['samesite'],
        ]);
    }
    header('Location: ./', true, 303);
    exit;
}

if (isset($_SESSION['usuario_id']) && !isset($_SESSION['usuario_rol'])) {
    try {
        $consultaRol = Conexion::obtener()->prepare('SELECT rol FROM usuarios WHERE id = ?');
        $consultaRol->execute([$_SESSION['usuario_id']]);
        $_SESSION['usuario_rol'] = $consultaRol->fetchColumn();
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
    }
}
if (isset($_SESSION['usuario_id'])) {
    $_SESSION['csrf_logout'] ??= bin2hex(random_bytes(32));
}

$rutas = require __DIR__ . '/../config/rutas.php';
$pagina = $_GET['pagina'] ?? 'inicio';
$ruta = !$errorDelServidor && is_string($pagina) ? ($rutas[$pagina] ?? null) : null;
$titulo = $ruta[0] ?? 'Página no encontrada';
$vista = __DIR__ . '/vistas/' . ($ruta[1] ?? 'errores/404.php');

if ($ruta === null) {
    http_response_code(404);
} elseif ($pagina === 'servicios') {
    try {
        $servicios = Servicio::listarActivos();
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        http_response_code(503);
        $servicios = null;
    }
} elseif ($pagina === 'mis-perros') {
    $perros = null;
    if (isset($_SESSION['usuario_id'])) {
        try {
            $perros = Perro::listarPorDueno((int) $_SESSION['usuario_id']);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
        }
    }
} elseif ($pagina === 'login') {
    $_SESSION['csrf_login'] ??= bin2hex(random_bytes(32));
    $errorLogin = null;
    $emailLogin = '';

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        require_once __DIR__ . '/../app/controladores/AuthControlador.php';
        $emailLogin = is_string($_POST['email'] ?? null) ? $_POST['email'] : '';

        try {
            $errorLogin = (new AuthControlador())->iniciarSesion($_POST);
            if ($errorLogin === null) {
                header('Location: ./', true, 303);
                exit;
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            $errorLogin = 'El inicio de sesión no está disponible en este momento.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ($errorDelServidor): ?>
        <base href="/">
    <?php endif; ?>
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?> | MaxNBob</title>
    <link rel="stylesheet" href="assets/css/estilos.css?v=<?= filemtime(__DIR__ . '/assets/css/estilos.css') ?>">
    <script src="assets/js/principal.js" defer></script>
</head>
<body>
    <?php require __DIR__ . '/vistas/layouts/cabecera.php'; ?>
    <main class="container-wide">
        <?php if ($ruta !== null && $pagina !== 'inicio'): ?>
            <h1 class="page-title"><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></h1>
        <?php endif; ?>
        <?php if (is_file($vista) && filesize($vista) > 0): ?>
            <?php require $vista; ?>
        <?php else: ?>
            <p>Esta sección todavía no está disponible.</p>
        <?php endif; ?>
    </main>
    <?php require __DIR__ . '/vistas/layouts/pie.php'; ?>
</body>
</html>
