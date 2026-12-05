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
} elseif ($pagina === 'cuestionario') {
    $respuestasCuestionario = [];
    $errorCuestionario = null;
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        require_once __DIR__ . '/../app/controladores/CuestionarioControlador.php';
        $respuestasCuestionario = (new CuestionarioControlador())->recogerRespuestas($_POST);
        if (count($respuestasCuestionario) !== count(Cuestionario::PREGUNTAS)) {
            http_response_code(422);
            $errorCuestionario = 'Selecciona una opción en cada pregunta.';
        } elseif (($_POST['accion'] ?? null) !== 'editar-respuestas') {
            $recomendacionCuestionario = Cuestionario::recomendar($respuestasCuestionario);
            $titulo = 'Resultado del cuestionario';
            $vista = __DIR__ . '/vistas/cuestionario/resultado.php';
        }
    }
} elseif ($pagina === 'servicios') {
    require_once __DIR__ . '/../app/controladores/ServicioControlador.php';
    $controladorServicio = new ServicioControlador();
    $nuevaReserva = ($_GET['accion'] ?? null) === 'nuevaReserva';
    $servicios = null;
    $datosReserva = null;
    if ($nuevaReserva) {
        $titulo = 'Nueva reserva';
        $vista = __DIR__ . '/vistas/reservas/crear.php';
    }

    try {
        if ($nuevaReserva) {
            $datosPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;
            $seleccionReserva = $datosPost ?? $_GET;
            $datosReserva = $controladorServicio->nuevaReserva(
                $_GET['servicio_id'] ?? null,
                $seleccionReserva['fecha'] ?? null,
                $seleccionReserva['perro_id'] ?? null,
                $datosPost
            );
            if ($datosReserva === null) {
                http_response_code(404);
            }
        } else {
            [$servicios, $provinciasServicios, $busquedaServicios, $provinciaServicios] = $controladorServicio->listar(
                $_GET['buscar'] ?? null,
                $_GET['provincia'] ?? null
            );
        }
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        http_response_code(503);
    }
} elseif ($pagina === 'clientes') {
    require_once __DIR__ . '/../app/controladores/ReservaControlador.php';
    $clientes = null;
    $errorClientes = false;
    try {
        $clientes = (new ReservaControlador())->clientes();
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        http_response_code(503);
        $errorClientes = true;
    }
} elseif ($pagina === 'clases') {
    require_once __DIR__ . '/../app/controladores/ServicioControlador.php';
    require_once __DIR__ . '/../app/controladores/ReservaControlador.php';
    $controladorServicio = new ServicioControlador();
    $agendaClases = null;
    $errorAgendaClases = false;
    $accionClase = $_GET['accion'] ?? null;
    $datosPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;
    if ($accionClase === 'nuevaClase' || $accionClase === 'editarClase') {
        $esEdicionClase = $accionClase === 'editarClase';
        $servicioId = $_GET['servicio_id'] ?? null;
        $titulo = $esEdicionClase ? 'Editar clase' : 'Nueva clase';
        $vista = __DIR__ . '/vistas/servicios/crear.php';
        $urlFormularioClase = '?' . http_build_query(['pagina' => 'clases', 'accion' => $accionClase]
            + ($esEdicionClase ? ['servicio_id' => $servicioId] : []));
        try {
            $formularioClase = $esEdicionClase
                ? $controladorServicio->editarClase($servicioId, $datosPost)
                : $controladorServicio->crearClase($datosPost);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            $formularioClase = [null, 'No hemos podido cargar la clase. Inténtalo más tarde.'];
        }
    } else {
        $misClases = null;
        $claseGuardada = false;
        $claseBorrada = false;
        $claseConfirmada = false;
        $errorBorrarClase = null;
        if (($datosPost['accion'] ?? null) === 'borrarClase') {
            try {
                $errorBorrarClase = $controladorServicio->borrarClase($datosPost);
            } catch (PDOException $exception) {
                error_log($exception->getMessage());
                http_response_code(503);
                $errorBorrarClase = 'No hemos podido borrar la clase. Inténtalo más tarde.';
            }
        }
        try {
            $confirmacionClase = ($datosPost['accion'] ?? null) === 'confirmarClase' ? $datosPost : null;
            $agendaClases = (new ReservaControlador())->clases(
                $_GET['fecha'] ?? null,
                $confirmacionClase,
                $_GET['periodo'] ?? null,
                $_GET['semana'] ?? null
            );
            if ($agendaClases !== null) {
                $misClases = $controladorServicio->misClases();
                $claseGuardada = $_SESSION['clase_guardada'] ?? false;
                $claseBorrada = $_SESSION['clase_borrada'] ?? false;
                $claseConfirmada = $_SESSION['clase_confirmada'] ?? false;
                unset($_SESSION['clase_guardada'], $_SESSION['clase_borrada'], $_SESSION['clase_confirmada']);
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            $errorAgendaClases = true;
        }
    }
} elseif ($pagina === 'mis-reservas') {
    require_once __DIR__ . '/../app/controladores/ReservaControlador.php';
    $controladorReserva = new ReservaControlador();
    $misReservas = null;
    $reservaGuardada = false;
    $reservaCancelada = false;
    $errorCancelarReserva = null;
    $errorMisReservas = false;
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['accion'] ?? null) === 'cancelarReserva') {
        try {
            $errorCancelarReserva = $controladorReserva->cancelar($_POST);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            $errorCancelarReserva = 'No hemos podido cancelar la reserva. Inténtalo más tarde.';
        }
    }
    try {
        $misReservas = $controladorReserva->listar();
        if ($misReservas !== null) {
            $_SESSION['csrf_cancelar_reserva'] ??= bin2hex(random_bytes(32));
            $reservaGuardada = $_SESSION['reserva_guardada'] ?? false;
            $reservaCancelada = $_SESSION['reserva_cancelada'] ?? false;
            unset($_SESSION['reserva_guardada'], $_SESSION['reserva_cancelada']);
        }
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        http_response_code(503);
        $errorMisReservas = true;
    }
} elseif ($pagina === 'mis-perros') {
    $esDueno = isset($_SESSION['usuario_id']) && ($_SESSION['usuario_rol'] ?? null) === 'dueno';
    $esPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    $perros = null;
    if ($esDueno) {
        require_once __DIR__ . '/../app/controladores/PerroControlador.php';
        $controladorPerro = new PerroControlador();
        $usuarioId = (int) $_SESSION['usuario_id'];
        if (($_GET['accion'] ?? null) === 'crear') {
            $titulo = 'Crear un nuevo perro';
            $vista = __DIR__ . '/vistas/perros/crear.php';
            [$camposPerro, $errorPerro] = $controladorPerro->crear($usuarioId, $esPost ? $_POST : null);
        } else {
            if ($esPost) {
                header('Allow: GET, HEAD');
                http_response_code(405);
            }
            try {
                $perros = $controladorPerro->listar($usuarioId);
                $perroCreadoId = $_SESSION['perro_creado_id'] ?? null;
                unset($_SESSION['perro_creado_id']);
            } catch (PDOException $exception) {
                error_log($exception->getMessage());
                http_response_code(503);
            }
        }
    } elseif (isset($_SESSION['usuario_id']) || $esPost) {
        http_response_code(403);
    }
} elseif (in_array($pagina, ['perfil', 'editar-perfil', 'cambiar-contrasena'], true)) {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ?pagina=login', true, 303);
        exit;
    }

    $perfil = null;
    $errorPerfil = null;
    $perfilGuardado = false;
    $contrasenaGuardada = false;
    try {
        $perfil = Usuario::buscarPorId((int) $_SESSION['usuario_id']);
        if ($perfil === null) {
            http_response_code(404);
            $errorPerfil = 'No se encontró el perfil de esta cuenta.';
        } elseif ($pagina === 'editar-perfil') {
            $_SESSION['csrf_perfil'] ??= bin2hex(random_bytes(32));
            $camposPerfil = [
                'nombre' => $perfil->nombre,
                'email' => $perfil->email,
                'ciudad' => $perfil->ciudad ?? '',
                'provincia' => $perfil->provincia ?? '',
            ];
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                require_once __DIR__ . '/../app/controladores/AuthControlador.php';
                foreach (array_keys($camposPerfil) as $campo) {
                    $valor = $_POST[$campo] ?? '';
                    $camposPerfil[$campo] = is_string($valor) ? trim($valor) : '';
                }
                $errorPerfil = (new AuthControlador())->editarPerfil($perfil, $camposPerfil, $_POST);
                if ($errorPerfil === null) {
                    header('Location: ?pagina=perfil', true, 303);
                    exit;
                }
            }
        } elseif ($pagina === 'cambiar-contrasena') {
            $_SESSION['csrf_contrasena'] ??= bin2hex(random_bytes(32));
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                require_once __DIR__ . '/../app/controladores/AuthControlador.php';
                $errorPerfil = (new AuthControlador())->cambiarContrasena($perfil, $_POST);
                if ($errorPerfil === null) {
                    header('Location: ?pagina=perfil', true, 303);
                    exit;
                }
            }
        } else {
            $perfilGuardado = $_SESSION['perfil_guardado'] ?? false;
            $contrasenaGuardada = $_SESSION['contrasena_guardada'] ?? false;
            unset($_SESSION['perfil_guardado'], $_SESSION['contrasena_guardada']);
        }
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        http_response_code(503);
        $errorPerfil = 'El perfil no está disponible en este momento.';
    }
} elseif ($pagina === 'registro') {
    if (isset($_SESSION['usuario_id'])) {
        header('Location: ./', true, 303);
        exit;
    }

    $_SESSION['csrf_registro'] ??= bin2hex(random_bytes(32));
    $errorRegistro = null;
    $camposRegistro = ['nombre' => '', 'email' => '', 'ciudad' => '', 'provincia' => '', 'rol' => ''];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        require_once __DIR__ . '/../app/controladores/AuthControlador.php';
        foreach (array_keys($camposRegistro) as $campo) {
            $valor = $_POST[$campo] ?? '';
            $camposRegistro[$campo] = is_string($valor) ? trim($valor) : '';
        }

        try {
            $errorRegistro = (new AuthControlador())->registrar($camposRegistro, $_POST);
            if ($errorRegistro === null) {
                $destino = $_SESSION['usuario_rol'] === 'dueno' ? '?pagina=servicios' : './';
                header('Location: ' . $destino, true, 303);
                exit;
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            $errorRegistro = 'El registro no está disponible en este momento.';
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
