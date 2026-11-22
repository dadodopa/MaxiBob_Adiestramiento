<?php

declare(strict_types=1);

final class Servicio
{
    public function __construct(
        public readonly int $adiestradorId,
        public readonly string $nombre,
        public readonly string $precio,
        public readonly ?string $descripcion = null,
        public readonly int $duracionMinutos = 60,
        public readonly bool $activo = true,
        public readonly ?int $id = null
    ) {
    }

    public static function listarActivos(): array
    {
        return Conexion::obtener()->query(
            "SELECT s.nombre, s.descripcion, s.precio, s.duracion_minutos,
                    u.nombre AS adiestrador, u.ciudad
             FROM servicios AS s
             INNER JOIN usuarios AS u ON u.id = s.adiestrador_id
             WHERE s.activo = 1 AND u.rol = 'adiestrador'
             ORDER BY s.nombre, u.nombre, s.id"
        )->fetchAll();
    }
}
