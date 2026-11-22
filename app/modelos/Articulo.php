<?php

declare(strict_types=1);

final class Articulo
{
    public function __construct(
        public readonly int $autorId,
        public readonly string $titulo,
        public readonly string $contenido,
        public readonly ?string $fechaPublicacion = null,
        public readonly ?int $id = null
    ) {
    }
}
