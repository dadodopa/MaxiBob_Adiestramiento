<?php

declare(strict_types=1);

final class Cuestionario
{
    public function __construct(
        public readonly int $actividad,
        public readonly int $experiencia,
        public readonly int $vivienda
    ) {
        foreach ([$actividad, $experiencia, $vivienda] as $valor) {
            if ($valor < 1 || $valor > 3) {
                throw new InvalidArgumentException('Las respuestas deben estar entre 1 y 3.');
            }
        }
    }
}
