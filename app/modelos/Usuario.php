<?php

declare(strict_types=1);

final class Usuario
{
    public function __construct(
        public readonly string $nombre,
        public readonly string $email,
        private readonly string $passwordHash,
        public readonly string $rol = 'dueno',
        public readonly ?string $ciudad = null,
        public readonly ?int $id = null
    ) {
    }

    public static function buscarPorEmail(string $email): ?self
    {
        $consulta = Conexion::obtener()->prepare(
            'SELECT id, nombre, email, password_hash, rol, ciudad FROM usuarios WHERE email = ?'
        );
        $consulta->execute([$email]);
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
            (int) $fila['id']
        );
    }


    public function verificarContrasena(string $contrasena): bool
    {
        return password_verify($contrasena, $this->passwordHash);
    }
}
