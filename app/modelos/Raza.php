<?php

declare(strict_types=1);

final class Raza
{
    public function __construct(
        public readonly string $nombre,
        public readonly int $actividad,
        public readonly int $experienciaMinima,
        public readonly int $adaptacionPiso,
        public readonly ?string $descripcion = null,
        public readonly ?int $id = null
    ) {
    }
}
