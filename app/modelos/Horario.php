<?php

declare(strict_types=1);

final class Horario
{
    public function __construct(
        public readonly int $adiestradorId,
        public readonly int $diaSemana,
        public readonly string $horaInicio,
        public readonly string $horaFin,
        public readonly ?int $id = null
    ) {
    }
}
