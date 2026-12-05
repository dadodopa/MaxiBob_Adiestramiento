<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/modelos/Cuestionario.php';
require_once __DIR__ . '/../app/controladores/CuestionarioControlador.php';

function comprobarIgual(mixed $esperado, mixed $obtenido, string $mensaje): void
{
    if ($esperado !== $obtenido) {
        throw new RuntimeException($mensaje . PHP_EOL
            . 'Esperado: ' . var_export($esperado, true) . PHP_EOL
            . 'Obtenido: ' . var_export($obtenido, true));
    }
}

$respuestas = [
    'tiempo' => 'mas-de-dos-horas',
    'vivienda' => 'casa',
    'paseos' => 'tres-o-mas',
    'objetivo' => 'trabajo',
    'tamano' => 'grande',
];
$controlador = new CuestionarioControlador();
$casosValidacion = [
    'acepta las cinco opciones válidas' => [$respuestas, $respuestas],
    'descarta campos ajenos al formulario' => [$respuestas + ['accion' => 'editar-respuestas'], $respuestas],
    'acepta un formulario vacío' => [[], []],
    'conserva las respuestas válidas de un formulario parcial' => [
        ['vivienda' => 'piso', 'tamano' => 'pequeno'],
        ['vivienda' => 'piso', 'tamano' => 'pequeno'],
    ],
    'descarta opciones desconocidas y valores que no son texto' => [
        ['vivienda' => 'otro', 'tiempo' => ['mas-de-dos-horas'], 'paseos' => 3, 'objetivo' => null, 'tamano' => 'grande'],
        ['tamano' => 'grande'],
    ],
];

$casosRecomendacion = [
    'recomienda un perro de trabajo grande con una rutina compatible' => [[], 'Labrador retriever', []],
    'respeta el objetivo de compañía' => [['objetivo' => 'compania'], 'Golden retriever', []],
    'respeta el objetivo de educar en casa' => [['objetivo' => 'educacion-en-casa'], 'Caniche grande', []],
    'respeta un tamaño específico' => [['tamano' => 'mediano'], 'Border collie', []],
    'sin preferencia admite todos los tamaños y resuelve el empate por orden' => [
        ['objetivo' => 'compania', 'tamano' => 'sin-preferencia'], 'Cocker spaniel inglés', [],
    ],
    'prefiere una raza compatible con el piso' => [
        ['objetivo' => 'compania', 'vivienda' => 'piso'], 'Galgo inglés', [],
    ],
    'detecta el ajuste de tiempo' => [
        ['tiempo' => 'entre-una-y-dos-horas'], 'Labrador retriever', ['Más de 2 horas'],
    ],
    'detecta el ajuste de paseos' => [
        ['paseos' => 'dos'], 'Labrador retriever', ['3 paseos o más'],
    ],
    'detecta el ajuste de espacio' => [
        ['vivienda' => 'piso'], 'Labrador retriever', ['espacio exterior amplio'],
    ],
    'combina los ajustes de tiempo, paseos y espacio' => [
        ['tiempo' => 'menos-de-una-hora', 'paseos' => 'ninguno', 'vivienda' => 'piso'],
        'Labrador retriever',
        ['Más de 2 horas', '3 paseos o más', 'espacio exterior amplio'],
    ],
    'prefiere la raza que requiere menos ajustes si ninguna encaja' => [
        ['tiempo' => 'menos-de-una-hora', 'paseos' => 'uno', 'vivienda' => 'piso', 'objetivo' => 'compania'],
        'Galgo inglés',
        ['Entre 1 y 2 horas', '2 paseos'],
    ],
    'resuelve los empates con ajustes por orden del catálogo' => [
        ['tiempo' => 'menos-de-una-hora', 'paseos' => 'dos', 'objetivo' => 'compania', 'tamano' => 'mediano'],
        'Cocker spaniel inglés',
        ['Entre 1 y 2 horas'],
    ],
];

$fallos = 0;
foreach ($casosValidacion as $nombre => [$datos, $esperado]) {
    try {
        comprobarIgual($esperado, $controlador->recogerRespuestas($datos), $nombre);
    } catch (Throwable $excepcion) {
        fwrite(STDERR, $excepcion->getMessage() . PHP_EOL);
        $fallos++;
    }
}

foreach ($casosRecomendacion as $nombre => [$cambios, $raza, $ajustes]) {
    try {
        $recomendacion = Cuestionario::recomendar($cambios + $respuestas);
        comprobarIgual($raza, $recomendacion['nombre'], $nombre . ' (raza)');
        comprobarIgual(count($ajustes), count($recomendacion['ajustes']), $nombre . ' (cantidad de ajustes)');
        foreach ($ajustes as $indice => $texto) {
            $ajuste = $recomendacion['ajustes'][$indice];
            comprobarIgual(true, str_contains($ajuste, $texto), $nombre . " (ajuste esperado: $texto)");
        }
    } catch (Throwable $excepcion) {
        fwrite(STDERR, $excepcion->getMessage() . PHP_EOL);
        $fallos++;
    }
}

$total = count($casosValidacion) + count($casosRecomendacion);
echo ($total - $fallos) . " de $total pruebas unitarias superadas." . PHP_EOL;
exit($fallos === 0 ? 0 : 1);
