<?php
class Perro
{
    public const RAZAS = [
        'Mestizo',
        'Akita inu',
        'Alaskan malamute',
        'American Staffordshire terrier',
        'Basenji',
        'Basset hound',
        'Beagle',
        'Bichón frisé',
        'Bichón habanero',
        'Bichón maltés',
        'Border collie',
        'Boston terrier',
        'Bóxer',
        'Braco de Weimar',
        'Bulldog americano',
        'Bulldog francés',
        'Bulldog inglés',
        'Bull terrier',
        'Caniche',
        'Cane corso',
        'Carlino',
        'Cavalier King Charles spaniel',
        'Chihuahua',
        'Chow chow',
        'Cocker spaniel americano',
        'Cocker spaniel inglés',
        'Collie',
        'Corgi galés de Cardigan',
        'Corgi galés de Pembroke',
        'Dálmata',
        'Dóberman',
        'Dogo argentino',
        'Fox terrier',
        'Galgo español',
        'Golden retriever',
        'Gran danés',
        'Husky siberiano',
        'Jack Russell terrier',
        'Labrador retriever',
        'Lhasa apso',
        'Mastín español',
        'Mastín del Pirineo',
        'Papillón',
        'Pastor alemán',
        'Pastor australiano',
        'Pastor belga malinois',
        'Pastor catalán',
        'Pastor de Shetland',
        'Pastor vasco',
        'Pekinés',
        'Perro de agua español',
        'Pinscher miniatura',
        'Podenco andaluz',
        'Podenco canario',
        'Podenco ibicenco',
        'Pomerania',
        'Presa canario',
        'Ratonero bodeguero andaluz',
        'Rottweiler',
        'San bernardo',
        'Samoyedo',
        'Schnauzer',
        'Schnauzer miniatura',
        'Setter inglés',
        'Shar pei',
        'Shiba inu',
        'Shih tzu',
        'Staffordshire bull terrier',
        'Teckel',
        'Terranova',
        'West Highland white terrier',
        'Whippet',
        'Yorkshire terrier',
        'Otra raza',
    ];

    public function __construct(
        public readonly int $usuarioId,
        public readonly string $nombre,
        public readonly ?string $raza = null,
        public readonly ?string $fechaNacimiento = null,
        public readonly ?int $id = null
    ) {
    }

    public function guardarNuevo(): int
    {
        $conexion = Conexion::obtener();
        $consulta = $conexion->prepare(
            'INSERT INTO perros (usuario_id, nombre, raza, fecha_nacimiento) VALUES (?, ?, ?, ?)'
        );
        $consulta->execute([$this->usuarioId, $this->nombre, $this->raza, $this->fechaNacimiento]);

        return (int) $conexion->lastInsertId();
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
