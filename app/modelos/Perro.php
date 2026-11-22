<?php
class Perro
{
    public function __construct(
        public readonly int $usuarioId,
        public readonly string $nombre,
        public readonly ?string $raza = null,
        public readonly ?string $fechaNacimiento = null,
        public readonly ?int $id = null
    ) {
    }
    /** @return list<Perro> */
    public function obtenerPerroDuenoID(): array
    {
        return self::listarPorDueno($this->usuarioId);
    }

    /** @return list<Perro> */
    public static function listarPorDueno(int $usuarioId): array
    {
        $consulta = Conexion::obtener()->prepare(
            'SELECT id, usuario_id, nombre, raza, fecha_nacimiento
             FROM perros
             WHERE usuario_id = ?
             ORDER BY nombre, id'
        );
        $consulta->execute([$usuarioId]);

        $perros = [];
        while ($fila = $consulta->fetch()) {
            $perros[] = new self(
                (int) $fila['usuario_id'],
                $fila['nombre'],
                $fila['raza'],
                $fila['fecha_nacimiento'],
                (int) $fila['id']
            );
        }

        return $perros;
    }
}
