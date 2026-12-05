<?php

declare(strict_types=1);

final class Usuario
{
    public const PROVINCIAS = [
        'A Coruña', 'Álava', 'Albacete', 'Alicante', 'Almería', 'Asturias', 'Ávila', 'Badajoz',
        'Barcelona', 'Bizkaia', 'Burgos', 'Cáceres', 'Cádiz', 'Cantabria', 'Castellón', 'Ceuta',
        'Ciudad Real', 'Córdoba', 'Cuenca', 'Gipuzkoa', 'Girona', 'Granada', 'Guadalajara', 'Huelva',
        'Huesca', 'Illes Balears', 'Jaén', 'La Rioja', 'Las Palmas', 'León', 'Lleida', 'Lugo',
        'Madrid', 'Málaga', 'Melilla', 'Murcia', 'Navarra', 'Ourense', 'Palencia', 'Pontevedra',
        'Salamanca', 'Santa Cruz de Tenerife', 'Segovia', 'Sevilla', 'Soria', 'Tarragona', 'Teruel',
        'Toledo', 'Valencia', 'Valladolid', 'Zamora', 'Zaragoza',
    ];

    public function __construct(
        public readonly string $nombre,
        public readonly string $email,
        private readonly string $passwordHash,
        public readonly string $rol = 'dueno',
        public readonly ?string $ciudad = null,
        public readonly ?int $id = null,
        public readonly ?string $provincia = null
    ) {
    }

    public static function buscarPorEmail(string $email): ?self
    {
        return self::buscar('email', $email);
    }

    public static function buscarPorId(int $id): ?self
    {
        return self::buscar('id', $id);
    }

    private static function buscar(string $campo, string|int $valor): ?self
    {
        $consulta = Conexion::obtener()->prepare(
            "SELECT id, nombre, email, password_hash, rol, ciudad, provincia FROM usuarios WHERE $campo = ?"
        );
        $consulta->execute([$valor]);
        $fila = $consulta->fetch();

        if ($fila === false) {
            return null;
        }

        return new self(
            $fila['nombre'],
            $fila['email'],
            $fila['password_hash'],
            $fila['rol'],
            $fila['ciudad'],
            (int) $fila['id'],
            $fila['provincia']
        );
    }


    public function guardarNuevo(): self
    {
        $conexion = Conexion::obtener();
        $consulta = $conexion->prepare(
            'INSERT INTO usuarios (nombre, email, password_hash, rol, ciudad, provincia) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $consulta->execute([$this->nombre, $this->email, $this->passwordHash, $this->rol, $this->ciudad, $this->provincia]);

        return new self($this->nombre, $this->email, $this->passwordHash, $this->rol, $this->ciudad, (int) $conexion->lastInsertId(), $this->provincia);
    }

    public function actualizarPerfil(string $nombre, string $email, ?string $ciudad, ?string $provincia): void
    {
        $consulta = Conexion::obtener()->prepare(
            'UPDATE usuarios SET nombre = ?, email = ?, ciudad = ?, provincia = ? WHERE id = ?'
        );
        $consulta->execute([$nombre, $email, $ciudad, $provincia, $this->id]);
    }

    public function actualizarContrasena(string $nuevoHash): bool
    {
        $consulta = Conexion::obtener()->prepare(
            'UPDATE usuarios SET password_hash = ? WHERE id = ? AND password_hash = ?'
        );
        $consulta->execute([$nuevoHash, $this->id, $this->passwordHash]);

        return $consulta->rowCount() === 1;
    }

    public function verificarContrasena(string $contrasena): bool
    {
        return password_verify($contrasena, $this->passwordHash);
    }
}
