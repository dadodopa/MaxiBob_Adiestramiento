<?php

declare(strict_types=1);

final class Horario
{
    public function __construct(
        public readonly int $adiestradorId,
        public readonly int $diaSemana,
        public readonly string $horaInicio,
        public readonly string $horaFin,
        public readonly ?int $id = null
    ) {
    }

    /** @return list<string> */
    public static function obtenerHorasLibres(
        int $adiestradorId,
        int $duracionMinutos,
        DateTimeImmutable $fecha,
        ?DateTimeImmutable $ahora = null
    ): array
    {
        if ($duracionMinutos < 1) {
            return [];
        }

        $consulta = Conexion::obtener()->prepare(
            "SELECT hora_inicio, hora_fin FROM horarios
             WHERE adiestrador_id = ? AND dia_semana = ?
               AND hora_inicio >= '00:00:00' AND hora_fin <= '24:00:00'
             ORDER BY hora_inicio"
        );
        $consulta->execute([$adiestradorId, $fecha->format('N')]);
        $franjas = $consulta->fetchAll();
        if ($franjas === []) {
            return [];
        }

        $ocupadas = Reserva::listarOcupadasPorAdiestrador($adiestradorId, $fecha);
        $dia = $fecha->format('Y-m-d');
        $zona = $fecha->getTimezone();
        $duracion = new DateInterval('PT' . $duracionMinutos . 'M');
        $horas = [];

        foreach ($franjas as $franja) {
            $inicio = new DateTimeImmutable($dia . ' ' . $franja['hora_inicio'], $zona);
            $finFranja = new DateTimeImmutable($dia . ' ' . $franja['hora_fin'], $zona);

            for ($fin = $inicio->add($duracion); $fin <= $finFranja; $inicio = $fin, $fin = $inicio->add($duracion)) {
                if ($ahora !== null && $inicio < $ahora) {
                    continue;
                }
                $inicioCita = $inicio->format('Y-m-d H:i:s');
                $finCita = $fin->format('Y-m-d H:i:s');
                $hora = $inicio->format($inicio->format('s') === '00' ? 'H:i' : 'H:i:s');
                foreach ($ocupadas as $reserva) {
                    if ($inicioCita < $reserva['fecha_fin'] && $finCita > $reserva['fecha_inicio']) {
                        continue 2;
                    }
                }

                $horas[$hora] = $hora;
            }
        }

        ksort($horas, SORT_STRING);
        return array_values($horas);
    }
}
