<?php

declare(strict_types=1);

final class Cuestionario
{
    public const PREGUNTAS = [
        'tiempo' => [
            'texto' => '¿Cuánto tiempo puedes dedicarle al perro cada día?',
            'opciones' => [
                'menos-de-una-hora' => 'Menos de 1 hora',
                'entre-una-y-dos-horas' => 'Entre 1 y 2 horas',
                'mas-de-dos-horas' => 'Más de 2 horas',
            ],
        ],
        'vivienda' => [
            'texto' => '¿Vives en una casa o en un piso?',
            'opciones' => [
                'casa' => 'Casa',
                'piso' => 'Piso',
            ],
        ],
        'paseos' => [
            'texto' => '¿Cuántos paseos puedes darle al día?',
            'opciones' => [
                'ninguno' => 'Ninguno',
                'uno' => '1 paseo',
                'dos' => '2 paseos',
                'tres-o-mas' => '3 paseos o más',
            ],
        ],
        'objetivo' => [
            'texto' => '¿Qué buscas al tener un perro?',
            'opciones' => [
                'compania' => 'Un perro de compañía',
                'trabajo' => 'Un perro de trabajo',
                'educacion-en-casa' => 'Educarlo yo en casa',
            ],
        ],
        'tamano' => [
            'texto' => '¿Qué tamaño prefieres que tenga el perro de adulto?',
            'opciones' => [
                'pequeno' => 'Pequeño',
                'mediano' => 'Mediano',
                'grande' => 'Grande',
                'sin-preferencia' => 'Sin preferencia',
            ],
        ],
    ];

    private const NIVEL_TIEMPO = [
        'menos-de-una-hora' => 1,
        'entre-una-y-dos-horas' => 2,
        'mas-de-dos-horas' => 3,
    ];

    private const NUMERO_PASEOS = ['ninguno' => 0, 'uno' => 1, 'dos' => 2, 'tres-o-mas' => 3];

    // Los mínimos son criterios orientativos del cuestionario. El orden resuelve empates.
    private const RAZAS_POR_OBJETIVO = [
        'compania' => [
            [
                'nombre' => 'Cocker spaniel inglés',
                'tamano' => 'mediano',
                'tiempoMinimo' => 'entre-una-y-dos-horas',
                'paseosMinimos' => 'dos',
                'aptoPiso' => false,
                'motivo' => 'Es un compañero activo para una rutina en casa con tiempo para pasear y jugar. Su pelo requiere cepillado diario.',
                'fuente' => 'https://www.akc.org/dog-breeds/english-cocker-spaniel/',
            ],
            [
                'nombre' => 'Bichón frisé',
                'tamano' => 'pequeno',
                'tiempoMinimo' => 'menos-de-una-hora',
                'paseosMinimos' => 'uno',
                'aptoPiso' => true,
                'motivo' => 'Es un perro de compañía pequeño que puede vivir en un piso. Sus cuidados diarios incluyen paseos, juego y cepillado.',
                'fuente' => 'https://www.royalkennelclub.com/search/breeds-a-to-z/breeds/toy/bichon-frise/',
            ],
            [
                'nombre' => 'Whippet',
                'tamano' => 'mediano',
                'tiempoMinimo' => 'entre-una-y-dos-horas',
                'paseosMinimos' => 'dos',
                'aptoPiso' => true,
                'motivo' => 'Es un compañero de tamaño mediano que puede vivir en un piso con paseos diarios y acceso a un espacio seguro para correr.',
                'fuente' => 'https://www.akc.org/expert-advice/dog-breeds/whippet-right-for-you/',
            ],
            [
                'nombre' => 'Golden retriever',
                'tamano' => 'grande',
                'tiempoMinimo' => 'mas-de-dos-horas',
                'paseosMinimos' => 'tres-o-mas',
                'aptoPiso' => false,
                'motivo' => 'Es un compañero grande y activo que disfruta de los juegos de cobro y necesita tiempo diario para hacer ejercicio.',
                'fuente' => 'https://www.royalkennelclub.com/search/breeds-a-to-z/breeds/gundog/retriever-golden/',
            ],
            [
                'nombre' => 'Galgo inglés',
                'tamano' => 'grande',
                'tiempoMinimo' => 'entre-una-y-dos-horas',
                'paseosMinimos' => 'dos',
                'aptoPiso' => true,
                'motivo' => 'Un galgo inglés adulto puede ser un compañero tranquilo en casa. Necesita paseos diarios y oportunidades para explorar con seguridad.',
                'fuente' => 'https://www.greyhoundtrust.org.uk/home-a-greyhound/all-about-greyhounds',
            ],
        ],
        'trabajo' => [
            [
                'nombre' => 'Labrador retriever',
                'tamano' => 'grande',
                'tiempoMinimo' => 'mas-de-dos-horas',
                'paseosMinimos' => 'tres-o-mas',
                'aptoPiso' => false,
                'motivo' => 'Es una raza activa con aptitudes para tareas de cobro, como buscar y traer objetos. Necesita una rutina con ejercicio y entrenamiento.',
                'fuente' => 'https://www.royalkennelclub.com/search/breeds-a-to-z/breeds/gundog/retriever-labrador/',
            ],
            [
                'nombre' => 'Border collie',
                'tamano' => 'mediano',
                'tiempoMinimo' => 'mas-de-dos-horas',
                'paseosMinimos' => 'tres-o-mas',
                'aptoPiso' => false,
                'motivo' => 'Es un perro de pastoreo que necesita bastante ejercicio y tareas que lo mantengan ocupado.',
                'fuente' => 'https://www.royalkennelclub.com/search/breeds-a-to-z/breeds/pastoral/border-collie/',
            ],
            [
                'nombre' => 'Jack Russell terrier',
                'tamano' => 'pequeno',
                'tiempoMinimo' => 'entre-una-y-dos-horas',
                'paseosMinimos' => 'dos',
                'aptoPiso' => false,
                'motivo' => 'Es un terrier pequeño y activo criado para la caza. Encaja con actividades que aprovechen su energía y le den tareas concretas.',
                'fuente' => 'https://www.royalkennelclub.com/search/breeds-a-to-z/breeds/terrier/jack-russell-terrier/',
            ],
            [
                'nombre' => 'Schnauzer miniatura',
                'tamano' => 'pequeno',
                'tiempoMinimo' => 'entre-una-y-dos-horas',
                'paseosMinimos' => 'dos',
                'aptoPiso' => true,
                'motivo' => 'Se crió como perro de granja para controlar roedores. Es un perro pequeño que puede adaptarse a un piso con actividad y entrenamiento diarios.',
                'fuente' => 'https://www.akc.org/dog-breeds/miniature-schnauzer/',
            ],
        ],
        'educacion-en-casa' => [
            [
                'nombre' => 'Caniche toy',
                'tamano' => 'pequeno',
                'tiempoMinimo' => 'entre-una-y-dos-horas',
                'paseosMinimos' => 'dos',
                'aptoPiso' => true,
                'motivo' => 'Es un perro pequeño e inteligente que puede vivir en un piso y combinar los paseos con sesiones cortas de educación en casa.',
                'fuente' => 'https://www.royalkennelclub.com/search/breeds-a-to-z/breeds/utility/poodle-toy/',
            ],
            [
                'nombre' => 'Papillón',
                'tamano' => 'pequeno',
                'tiempoMinimo' => 'menos-de-una-hora',
                'paseosMinimos' => 'uno',
                'aptoPiso' => true,
                'motivo' => 'Es un perro pequeño y atento que destaca en ejercicios de obediencia. Las sesiones de educación se pueden combinar con paseos y juego.',
                'fuente' => 'https://www.royalkennelclub.com/search/breeds-a-to-z/breeds/toy/papillon/',
            ],
            [
                'nombre' => 'Pastor de Shetland',
                'tamano' => 'mediano',
                'tiempoMinimo' => 'entre-una-y-dos-horas',
                'paseosMinimos' => 'dos',
                'aptoPiso' => false,
                'motivo' => 'Es un perro de pastoreo atento que puede disfrutar de aprender ejercicios de obediencia, además de salir a pasear y jugar.',
                'fuente' => 'https://www.royalkennelclub.com/search/breeds-a-to-z/breeds/pastoral/shetland-sheepdog/',
            ],
            [
                'nombre' => 'Caniche grande',
                'tamano' => 'grande',
                'tiempoMinimo' => 'entre-una-y-dos-horas',
                'paseosMinimos' => 'dos',
                'aptoPiso' => false,
                'motivo' => 'Es un perro activo que aprende con facilidad. Necesita combinar el entrenamiento en casa con ejercicio y juego a diario.',
                'fuente' => 'https://www.akc.org/dog-breeds/poodle-standard/',
            ],
        ],
    ];

    public static function recomendar(array $respuestas): array
    {
        $razas = self::RAZAS_POR_OBJETIVO[$respuestas['objetivo']];
        $tiempoDisponible = self::NIVEL_TIEMPO[$respuestas['tiempo']];
        $paseosDisponibles = self::NUMERO_PASEOS[$respuestas['paseos']];
        $mejorAjuste = null;
        $menorDiferencia = PHP_INT_MAX;

        foreach ($razas as $raza) {
            if ($respuestas['tamano'] !== 'sin-preferencia' && $respuestas['tamano'] !== $raza['tamano']) {
                continue;
            }

            $faltaTiempo = max(0, self::NIVEL_TIEMPO[$raza['tiempoMinimo']] - $tiempoDisponible);
            $faltanPaseos = max(0, self::NUMERO_PASEOS[$raza['paseosMinimos']] - $paseosDisponibles);
            $requiereEspacio = $respuestas['vivienda'] === 'piso' && !$raza['aptoPiso'];
            $diferencia = $faltaTiempo + $faltanPaseos + (int) $requiereEspacio;
            if ($diferencia >= $menorDiferencia) {
                continue;
            }

            $ajustes = [];
            if ($faltaTiempo > 0) {
                $tiempo = self::PREGUNTAS['tiempo']['opciones'][$raza['tiempoMinimo']];
                $ajustes[] = "Dedicar más tiempo al día al ejercicio, el juego y los cuidados ($tiempo).";
            }
            if ($faltanPaseos > 0) {
                $paseos = self::PREGUNTAS['paseos']['opciones'][$raza['paseosMinimos']];
                $ajustes[] = "Organizar paseos diarios ($paseos), además de las salidas para hacer sus necesidades.";
            }
            if ($requiereEspacio) {
                $ajustes[] = 'Asegurar acceso habitual a un espacio exterior amplio para hacer ejercicio.';
            }

            $mejorAjuste = $raza + ['ajustes' => $ajustes];
            $menorDiferencia = $diferencia;
            if ($diferencia === 0) {
                break;
            }
        }

        return $mejorAjuste ?? throw new LogicException('El catálogo debe incluir cada tamaño para cada objetivo.');
    }
}
