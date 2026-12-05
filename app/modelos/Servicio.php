<?php

declare(strict_types=1);

final class Servicio
{
    private const DESDE_ACTIVOS = " FROM servicios AS s
                                    INNER JOIN usuarios AS u ON u.id = s.adiestrador_id
                                    WHERE s.activo = 1 AND u.rol = 'adiestrador'";

    private const CONSULTA_ACTIVOS = 'SELECT s.id, s.adiestrador_id, s.nombre, s.descripcion, s.precio, s.duracion_minutos,
                                            u.nombre AS adiestrador, u.ciudad, u.provincia' . self::DESDE_ACTIVOS;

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

    public static function listarActivos(string $busqueda = '', string $provincia = ''): array
    {
        $sql = self::CONSULTA_ACTIVOS;
        $parametros = [];
        if ($busqueda !== '') {
            $patron = '%' . strtr($busqueda, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $sql .= " AND (s.nombre LIKE ? ESCAPE '!' OR u.nombre LIKE ? ESCAPE '!')";
            $parametros = [$patron, $patron];
        }
        if ($provincia !== '') {
            $sql .= ' AND u.provincia = ?';
            $parametros[] = $provincia;
        }

        $consulta = Conexion::obtener()->prepare($sql . ' ORDER BY s.nombre, u.nombre, s.id');
        $consulta->execute($parametros);

        return $consulta->fetchAll();
    }

    public static function listarProvinciasActivas(): array
    {
        return Conexion::obtener()->query(
            "SELECT DISTINCT u.provincia" . self::DESDE_ACTIVOS . " AND u.provincia <> '' ORDER BY u.provincia"
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function listarPorAdiestrador(int $adiestradorId): array
    {
        $consulta = Conexion::obtener()->prepare(
            'SELECT id, nombre, precio, duracion_minutos FROM servicios
             WHERE adiestrador_id = ? AND activo = 1 ORDER BY nombre, id'
        );
        $consulta->execute([$adiestradorId]);

        return $consulta->fetchAll();
    }

    public function guardarNuevo(): void
    {
        $consulta = Conexion::obtener()->prepare(
            'INSERT INTO servicios (adiestrador_id, nombre, descripcion, precio, duracion_minutos, activo)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $consulta->execute([
            $this->adiestradorId, $this->nombre, $this->descripcion, $this->precio, $this->duracionMinutos, (int) $this->activo,
        ]);
    }

    public static function buscarPorAdiestrador(int $id, int $adiestradorId): ?array
    {
        $consulta = Conexion::obtener()->prepare(
            'SELECT nombre, descripcion, precio, duracion_minutos FROM servicios
             WHERE id = ? AND adiestrador_id = ? AND activo = 1'
        );
        $consulta->execute([$id, $adiestradorId]);
        $servicio = $consulta->fetch();

        return $servicio === false ? null : $servicio;
    }

    public function actualizar(int $id): bool
    {
        $consulta = Conexion::obtener()->prepare(
            'UPDATE servicios SET nombre = ?, descripcion = ?, precio = ?, duracion_minutos = ?
             WHERE id = ? AND adiestrador_id = ? AND activo = 1'
        );
        $consulta->execute([
            $this->nombre, $this->descripcion, $this->precio, $this->duracionMinutos, $id, $this->adiestradorId,
        ]);

        // MySQL devuelve cero filas si se guardan los mismos valores.
        return $consulta->rowCount() === 1 || self::buscarPorAdiestrador($id, $this->adiestradorId) !== null;
    }

    public static function retirarPorAdiestrador(int $id, int $adiestradorId): bool
    {
        $consulta = Conexion::obtener()->prepare(
            'UPDATE servicios SET activo = 0 WHERE id = ? AND adiestrador_id = ? AND activo = 1'
        );
        $consulta->execute([$id, $adiestradorId]);

        return $consulta->rowCount() === 1;
    }

    public static function buscarActivo(int $id, bool $bloquear = false): ?array
    {
        $consulta = Conexion::obtener()->prepare(self::CONSULTA_ACTIVOS . ' AND s.id = ?' . ($bloquear ? ' FOR UPDATE' : ''));
        $consulta->execute([$id]);
        $servicio = $consulta->fetch();

        return $servicio === false ? null : $servicio;
    }
}
