<?php

declare(strict_types=1);

function comprobar(bool $condicion, string $mensaje): void
{
    if (!$condicion) {
        throw new RuntimeException($mensaje);
    }
}

function solicitar(string $url, ?array $datos = null, ?string $cookie = null): array
{
    $cabeceras = $cookie === null ? [] : ['Cookie: ' . $cookie];
    $opciones = [
        'method' => $datos === null ? 'GET' : 'POST',
        'ignore_errors' => true,
        'follow_location' => 0,
        'timeout' => 5,
    ];
    if ($datos !== null) {
        $cabeceras[] = 'Content-Type: application/x-www-form-urlencoded';
        $opciones['content'] = http_build_query($datos);
    }
    $opciones['header'] = $cabeceras;

    $html = @file_get_contents($url, false, stream_context_create(['http' => $opciones]));
    if ($html === false || !preg_match('/^HTTP\/\S+ (\d{3})/', $http_response_header[0] ?? '', $estado)) {
        throw new RuntimeException('No se pudo obtener una respuesta HTTP de ' . $url);
    }

    $cabecerasRespuesta = [];
    foreach (array_slice($http_response_header, 1) as $linea) {
        [$nombre, $valor] = explode(':', $linea, 2);
        $cabecerasRespuesta[strtolower($nombre)] = trim($valor);
    }

    return [(int) $estado[1], $html, $cabecerasRespuesta];
}

function analizarHtml(string $html): DOMXPath
{
    $documento = new DOMDocument();
    $documento->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);

    return new DOMXPath($documento);
}

function leerCampos(DOMXPath $pagina, string $selector): array
{
    $campos = [];
    foreach ($pagina->query($selector) as $input) {
        $campos[$input->getAttribute('name')] = $input->getAttribute('value');
    }

    return $campos;
}

function probarRutas(string $base): void
{
    [$estado, $html] = solicitar($base . '/');
    comprobar($estado === 200 && str_contains($html, 'Bienvenido a MaxNBob'), 'La portada debe estar disponible.');

    [$estado, $html] = solicitar($base . '/?pagina=ruta-desconocida');
    comprobar($estado === 404 && str_contains($html, 'Error 404'), 'Una ruta inexistente debe mostrar el error 404.');

    foreach (['perfil', 'editar-perfil', 'cambiar-contrasena'] as $ruta) {
        [$estado, , $cabeceras] = solicitar($base . '/?pagina=' . $ruta);
        comprobar($estado === 303 && ($cabeceras['location'] ?? '') === '?pagina=login',
            'La ruta ' . $ruta . ' debe pedir iniciar sesión.');
    }

    [$estado, $html] = solicitar($base . '/?pagina=mis-reservas', [
        'accion' => 'cancelarReserva',
        'reserva_id' => '1',
    ]);
    comprobar($estado === 403 && str_contains($html, 'tu cuenta de propietario'),
        'La cancelación de reservas debe requerir una sesión de propietario.');
}

function probarFormulariosDeCuenta(string $base): void
{
    foreach (['login', 'registro'] as $ruta) {
        $url = $base . '/?pagina=' . $ruta;
        [$estado, $html, $cabeceras] = solicitar($url);
        $campos = leerCampos(analizarHtml($html), '//main//input[@type="hidden" and @name="csrf"]');
        comprobar($estado === 200 && !empty($campos['csrf']), 'El formulario de ' . $ruta . ' debe generar un token CSRF.');

        $cookie = explode(';', $cabeceras['set-cookie'] ?? '', 2)[0];
        comprobar($cookie !== '', 'El formulario de ' . $ruta . ' debe iniciar una sesión.');
        [$estado, $html] = solicitar($url, ['csrf' => 'incorrecto'], $cookie);
        comprobar($estado === 403 && str_contains($html, 'El formulario ha caducado'),
            'El formulario de ' . $ruta . ' debe rechazar un token CSRF inválido.');

        [$estado, $html] = solicitar($url, $campos + ['email' => 'correo-invalido'], $cookie);
        $pagina = analizarHtml($html);
        comprobar($estado === 200 && $pagina->query('//main//*[@role="alert"]')->length === 1,
            'Con un token válido, el formulario de ' . $ruta . ' debe validar los datos de la cuenta.');
    }
}

function probarCuestionario(string $base): void
{
    $url = $base . '/?pagina=cuestionario';
    [$estado, $html] = solicitar($url);
    $formulario = analizarHtml($html);
    comprobar($estado === 200 && $formulario->query('//main//fieldset')->length === 5
        && $formulario->query('//main//input[@type="radio" and @checked]')->length === 0,
        'El cuestionario debe mostrar cinco preguntas sin respuestas preseleccionadas.');

    $opciones = [];
    foreach ($formulario->query('//main//input[@type="radio"]') as $input) {
        $opciones[$input->getAttribute('name')][] = $input->getAttribute('value');
    }

    $respuestas = [
        'tiempo' => 'entre-una-y-dos-horas',
        'vivienda' => 'piso',
        'paseos' => 'dos',
        'objetivo' => 'compania',
        'tamano' => 'grande',
    ];
    [$estado, $html] = solicitar($url, $respuestas);
    $resultado = analizarHtml($html);
    comprobar($estado === 200 && str_contains($html, 'Galgo inglés')
        && $resultado->evaluate('normalize-space(//*[@id="titulo-recomendacion"])') === 'Raza sugerida',
        'Un perro grande de compañía para un piso con dos paseos debe sugerir un galgo inglés.');

    $datosEdicion = leerCampos($resultado, '//main//form[input[@name="accion" and @value="editar-respuestas"]]/input[@type="hidden"]');
    comprobar($datosEdicion === ['accion' => 'editar-respuestas'] + $respuestas,
        'El botón de edición debe enviar las cinco respuestas originales.');
    [$estado, $html] = solicitar($url, $datosEdicion);
    $seleccionadas = leerCampos(analizarHtml($html), '//main//input[@type="radio" and @checked]');
    comprobar($estado === 200 && $seleccionadas === $respuestas,
        'El formulario de edición debe recuperar las cinco selecciones.');

    [$estado, $html] = solicitar($url, ['paseos' => 'uno'] + $seleccionadas);
    comprobar($estado === 200 && str_contains($html, 'Raza a considerar')
        && str_contains($html, 'Organizar paseos diarios (2 paseos)'),
        'Al reducir los paseos, el resultado debe indicar el ajuste necesario.');

    $validas = $respuestas;
    unset($validas['tamano']);
    foreach ([[], ['tamano' => 'desconocido'], ['tamano' => ['grande']]] as $datosInvalidos) {
        [$estado, $html] = solicitar($url, $validas + $datosInvalidos);
        $pagina = analizarHtml($html);
        comprobar($estado === 422 && $pagina->query('//main//*[@role="alert"]')->length === 1
            && leerCampos($pagina, '//main//input[@type="radio" and @checked]') === $validas,
            'Las respuestas incompletas o inválidas deben mostrar un error y conservar las válidas.');
    }

    $combinaciones = [[]];
    foreach ($opciones as $campo => $valores) {
        $siguientes = [];
        foreach ($combinaciones as $combinacion) {
            foreach ($valores as $valor) {
                $siguientes[] = $combinacion + [$campo => $valor];
            }
        }
        $combinaciones = $siguientes;
    }

    $razasSugeridas = [];
    foreach ($combinaciones as $combinacion) {
        [$estado, $html] = solicitar($url, $combinacion);
        $pagina = analizarHtml($html);
        $titulo = $pagina->evaluate('normalize-space(//*[@id="titulo-recomendacion"])');
        $raza = $pagina->evaluate('normalize-space(//p[@class="quiz-result__recommendation"])');
        comprobar($estado === 200 && $raza !== '' && $pagina->query('//main//dl//dd')->length === 5
            && in_array($titulo, ['Raza sugerida', 'Raza a considerar'], true),
            'Debe aparecer una raza y cinco respuestas para ' . http_build_query($combinacion));

        if ($combinacion['paseos'] === 'ninguno') {
            comprobar($titulo === 'Raza a considerar' && str_contains($html, 'Organizar paseos diarios'),
                'Una rutina sin paseos debe mostrar el ajuste correspondiente.');
        }
        if ($titulo === 'Raza sugerida') {
            $razasSugeridas[$raza] = true;
        }
    }
    comprobar(count($razasSugeridas) >= 13, 'Las 13 razas del catálogo deben poder aparecer como sugerencia directa.');
    echo count($combinaciones) . " combinaciones del cuestionario verificadas.\n";
}

$temporal = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'maxnbob-pruebas-' . bin2hex(random_bytes(6));
if (!mkdir($temporal, 0700)) {
    exit(1);
}

$servidor = null;
$registro = $temporal . DIRECTORY_SEPARATOR . 'servidor.log';
$codigoSalida = 0;
try {
    $socket = @stream_socket_server('tcp://127.0.0.1:0');
    comprobar($socket !== false, 'No se pudo reservar un puerto local para las pruebas.');
    $direccion = stream_socket_get_name($socket, false);
    fclose($socket);

    $publico = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'public';
    $servidor = proc_open(
        [PHP_BINARY, '-d', 'session.save_path=' . $temporal, '-S', $direccion, '-t', $publico],
        [0 => ['pipe', 'r'], 1 => ['file', $registro, 'a'], 2 => ['redirect', 1]],
        $tuberias
    );
    comprobar(is_resource($servidor), 'No se pudo iniciar el servidor PHP.');
    fclose($tuberias[0]);

    $limite = microtime(true) + 5;
    do {
        $conexion = @stream_socket_client('tcp://' . $direccion, $errno, $error, 0.1);
        if ($conexion !== false) {
            fclose($conexion);
            break;
        }
        usleep(50_000);
    } while (microtime(true) < $limite && proc_get_status($servidor)['running']);
    comprobar($conexion !== false, 'El servidor PHP no empezó a escuchar.');

    $base = 'http://' . $direccion;
    probarRutas($base);
    probarFormulariosDeCuenta($base);
    probarCuestionario($base);
    echo "Pruebas funcionales superadas.\n";
} catch (Throwable $excepcion) {
    fwrite(STDERR, 'Fallo en las pruebas funcionales. ' . $excepcion->getMessage() . PHP_EOL);
    if (is_file($registro)) {
        fwrite(STDERR, implode('', array_slice(file($registro), -8)));
    }
    $codigoSalida = 1;
} finally {
    if (is_resource($servidor)) {
        proc_terminate($servidor);
        proc_close($servidor);
    }
    foreach (glob($temporal . DIRECTORY_SEPARATOR . '*') as $archivo) {
        unlink($archivo);
    }
    rmdir($temporal);
}

exit($codigoSalida);
