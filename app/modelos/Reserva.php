<?php

declare(strict_types=1);

final class Reserva
{
    private const CONDICION_CANCELABLE = "r.estado IN ('pendiente', 'confirmada') AND r.fecha_inicio > ?";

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

    public static function listarPorDueno(int $usuarioId): array
    {
        $consulta = Conexion::obtener()->prepare(
            'SELECT r.id, p.nombre AS perro, s.nombre AS servicio, u.nombre AS adiestrador,
                    r.fecha_inicio, r.precio_acordado, r.estado,
                    (' . self::CONDICION_CANCELABLE . ') AS cancelable
             FROM reservas AS r
             INNER JOIN perros AS p ON p.id = r.perro_id
             INNER JOIN servicios AS s ON s.id = r.servicio_id
             INNER JOIN usuarios AS u ON u.id = s.adiestrador_id
             WHERE r.usuario_id = ? ORDER BY r.fecha_inicio DESC, r.id DESC'
        );
        $consulta->execute([self::ahoraLocal(), $usuarioId]);

        return $consulta->fetchAll();
    }

    public static function cancelarPorDueno(int $reservaId, int $usuarioId): bool
    {
        $consulta = Conexion::obtener()->prepare(
            "UPDATE reservas AS r SET estado = 'cancelada'
             WHERE r.id = ? AND r.usuario_id = ? AND " . self::CONDICION_CANCELABLE
        );
        $consulta->execute([$reservaId, $usuarioId, self::ahoraLocal()]);

        return $consulta->rowCount() === 1;
    }

    private static function ahoraLocal(): string
    {
        return (new DateTimeImmutable('now', new DateTimeZone('Europe/Madrid')))->format('Y-m-d H:i:s');
    }

    public static function listarClasesDelDia(int $adiestradorId, DateTimeImmutable $fecha): array
    {
        return self::listarClasesEntre($adiestradorId, $fecha, $fecha->modify('+1 day'));
    }

    public static function listarClasesEntre(int $adiestradorId, DateTimeImmutable $desde, DateTimeImmutable $hasta): array
    {
        $consulta = Conexion::obtener()->prepare(
            'SELECT r.id, r.fecha_inicio, r.fecha_fin, r.estado,
                    s.nombre AS servicio, u.nombre AS cliente, p.nombre AS perro
             FROM reservas AS r
             INNER JOIN servicios AS s ON s.id = r.servicio_id
             INNER JOIN usuarios AS u ON u.id = r.usuario_id
             INNER JOIN perros AS p ON p.id = r.perro_id
             WHERE s.adiestrador_id = ? AND r.fecha_inicio >= ? AND r.fecha_inicio < ?
             ORDER BY r.fecha_inicio, r.id'
        );
        $consulta->execute([
            $adiestradorId,
            $desde->format('Y-m-d 00:00:00'),
            $hasta->format('Y-m-d 00:00:00'),
        ]);

        return $consulta->fetchAll();
    }

    public static function confirmarPendiente(int $reservaId, int $adiestradorId): bool
    {
        $consulta = Conexion::obtener()->prepare(
            "UPDATE reservas AS r
             INNER JOIN servicios AS s ON s.id = r.servicio_id
             SET r.estado = 'confirmada'
             WHERE r.id = ? AND s.adiestrador_id = ? AND r.estado = 'pendiente'"
        );
        $consulta->execute([$reservaId, $adiestradorId]);

        return $consulta->rowCount() === 1;
    }

    public static function listarClientesPorAdiestrador(int $adiestradorId): array
    {
        $consulta = Conexion::obtener()->prepare(
            "SELECT u.id AS cliente_id, u.nombre AS cliente, s.nombre AS servicio,
                    p.nombre AS perro, r.fecha_inicio, r.fecha_fin, r.estado
             FROM reservas AS r
             INNER JOIN servicios AS s ON s.id = r.servicio_id
             INNER JOIN usuarios AS u ON u.id = r.usuario_id
             INNER JOIN perros AS p ON p.id = r.perro_id
             WHERE s.adiestrador_id = ? AND u.rol = 'dueno'
             ORDER BY u.nombre, u.id, r.fecha_inicio DESC, r.id DESC"
        );
        $consulta->execute([$adiestradorId]);

        $clientes = [];
        while ($clase = $consulta->fetch()) {
            $clienteId = (int) $clase['cliente_id'];
            $clientes[$clienteId] ??= ['nombre' => $clase['cliente'], 'clases' => []];
            $clientes[$clienteId]['clases'][] = $clase;
        }

        return array_values($clientes);
    }

    public static function reservar(int $usuarioId, int $perroId, array $servicio, DateTimeImmutable $dia, string $hora): void
    {
        $conexion = Conexion::obtener();
        $adiestradorId = (int) $servicio['adiestrador_id'];
        $conexion->beginTransaction();

        try {
            // Todas las reservas del profesional pasan por el mismo bloqueo.
            $bloqueo = $conexion->prepare("SELECT id FROM usuarios WHERE id = ? AND rol = 'adiestrador' FOR UPDATE");
            $bloqueo->execute([$adiestradorId]);
            if ($bloqueo->fetchColumn() === false) {
                throw new DomainException('Servicio no disponible');
            }
            $bloqueo->closeCursor();

            $perro = $conexion->prepare('SELECT id FROM perros WHERE id = ? AND usuario_id = ? FOR UPDATE');
            $perro->execute([$perroId, $usuarioId]);
            if ($perro->fetchColumn() === false) {
                throw new DomainException('Selecciona uno de tus perros.');
            }
            $perro->closeCursor();

            $servicio = Servicio::buscarActivo((int) $servicio['id'], bloquear: true);
            if ($servicio === null || (int) $servicio['adiestrador_id'] !== $adiestradorId) {
                throw new DomainException('Servicio no disponible');
            }

            $duracion = (int) $servicio['duracion_minutos'];
            $ahora = new DateTimeImmutable('now', $dia->getTimezone());
            if (!in_array($hora, Horario::obtenerHorasLibres($adiestradorId, $duracion, $dia, $ahora), true)) {
                throw new DomainException('Esa hora ya no está disponible');
            }

            $inicio = new DateTimeImmutable($dia->format('Y-m-d') . ' ' . $hora, $dia->getTimezone());
            $fin = $inicio->add(new DateInterval('PT' . $duracion . 'M'));
            $alta = $conexion->prepare(
                "INSERT INTO reservas (usuario_id, perro_id, servicio_id, fecha_inicio, fecha_fin, precio_acordado, estado)
                 VALUES (?, ?, ?, ?, ?, ?, 'pendiente')"
            );
            $alta->execute([
                $usuarioId, $perroId, $servicio['id'], $inicio->format('Y-m-d H:i:s'),
                $fin->format('Y-m-d H:i:s'), $servicio['precio'],
            ]);
            $conexion->commit();
        } finally {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
        }
    }

    public static function listarOcupadasPorAdiestrador(int $adiestradorId, DateTimeImmutable $fecha): array
    {
        $consulta = Conexion::obtener()->prepare(
            "SELECT r.fecha_inicio, r.fecha_fin
             FROM reservas AS r
             INNER JOIN servicios AS s ON s.id = r.servicio_id
             WHERE s.adiestrador_id = ? AND r.estado IN ('pendiente', 'confirmada')
               AND r.fecha_inicio < ? AND r.fecha_fin > ?"
        );
        $consulta->execute([
            $adiestradorId,
            $fecha->modify('+1 day')->format('Y-m-d 00:00:00'),
            $fecha->format('Y-m-d 00:00:00'),
        ]);

        return $consulta->fetchAll();
    }
}
