<?php

declare(strict_types=1);

final class Reserva
{
    public function __construct(
        public readonly int $usuarioId,
        public readonly int $perroId,
        public readonly int $servicioId,
        public readonly string $fechaInicio,
        public readonly string $fechaFin,
        public readonly string $precioAcordado,
        public readonly string $estado = 'pendiente',
        public readonly ?int $id = null
    ) {
    }
}
