<?php

declare(strict_types=1);

final class ReservaControlador
{
    public function listar(): ?array
    {
        if (!isset($_SESSION['usuario_id'])) {
            return null;
        }
        if (($_SESSION['usuario_rol'] ?? null) !== 'dueno') {
            http_response_code(403);
            return null;
        }

        return Reserva::listarPorDueno((int) $_SESSION['usuario_id']);
    }

    public function cancelar(array $datos): string
    {
        if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? null) !== 'dueno') {
            http_response_code(403);
            return 'Inicia sesión con tu cuenta de propietario para cancelar una reserva.';
        }

        $token = $datos['csrf'] ?? null;
        if (!is_string($token) || !isset($_SESSION['csrf_cancelar_reserva'])
            || !hash_equals($_SESSION['csrf_cancelar_reserva'], $token)) {
            http_response_code(403);
            return 'El formulario ha caducado. Vuelve a intentarlo.';
        }

        $reservaId = filter_var($datos['reserva_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($reservaId === false) {
            http_response_code(422);
            return 'Selecciona una reserva válida.';
        }
        if (!Reserva::cancelarPorDueno($reservaId, (int) $_SESSION['usuario_id'])) {
            http_response_code(409);
            return 'Esta reserva ya no está disponible para cancelar.';
        }

        $_SESSION['reserva_cancelada'] = true;
        header('Location: ?pagina=mis-reservas', true, 303);
        exit;
    }

    public function clientes(): ?array
    {
        if (!isset($_SESSION['usuario_id'])) {
            return null;
        }
        if (($_SESSION['usuario_rol'] ?? null) !== 'adiestrador') {
            http_response_code(403);
            return null;
        }

        return Reserva::listarClientesPorAdiestrador((int) $_SESSION['usuario_id']);
    }

    public function clases(mixed $fecha, ?array $confirmacion = null, mixed $periodo = null, mixed $semana = null): ?array
    {
        if (!isset($_SESSION['usuario_id'])) {
            if ($confirmacion !== null) {
                http_response_code(403);
            }
            return null;
        }
        if (($_SESSION['usuario_rol'] ?? null) !== 'adiestrador') {
            http_response_code(403);
            return null;
        }

        $zona = new DateTimeZone('Europe/Madrid');
        $hoy = new DateTimeImmutable('today', $zona);
        $lunesActual = $hoy->modify('monday this week');
        $esSemana = $periodo === 'semana';
        $predeterminado = $esSemana ? $lunesActual : $hoy;
        $seleccion = ($esSemana ? $semana : $fecha) ?? $predeterminado->format('Y-m-d');
        $desde = is_string($seleccion) && preg_match('/\A[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}\z/', $seleccion) === 1
            ? DateTimeImmutable::createFromFormat('!Y-m-d', $seleccion, $zona)
            : false;
        $valida = $desde !== false && $desde->format('Y-m-d') === $seleccion
            && (!$esSemana || $desde->format('N') === '1');

        $adiestradorId = (int) $_SESSION['usuario_id'];
        $error = null;
        if (!$valida) {
            http_response_code(422);
            $desde = $predeterminado;
            $error = $esSemana ? 'Elige una semana válida.' : 'Elige una fecha válida.';
        }
        $fechaInicio = $desde->format('Y-m-d');
        $consulta = $esSemana ? ['periodo' => 'semana', 'semana' => $fechaInicio] : ['fecha' => $fechaInicio];
        $url = '?' . http_build_query(['pagina' => 'clases'] + $consulta);
        if ($valida && $confirmacion !== null) {
            $error = $this->confirmarClase($adiestradorId, $url, $confirmacion);
        }
        $_SESSION['csrf_confirmar_clase'] ??= bin2hex(random_bytes(32));

        $cantidadDias = $esSemana ? 5 : 1;
        $dias = [];
        for ($offset = 0; $offset < $cantidadDias; $offset++) {
            $dias[$desde->modify('+' . $offset . ' days')->format('Y-m-d')] = [];
        }
        if ($valida) {
            foreach (Reserva::listarClasesEntre($adiestradorId, $desde, $desde->modify('+' . $cantidadDias . ' days')) as $clase) {
                $dias[substr($clase['fecha_inicio'], 0, 10)][] = $clase;
            }
        }

        $semanas = [];
        if ($esSemana) {
            for ($offset = -12; $offset <= 12; $offset++) {
                $lunes = $desde->modify(sprintf('%+d weeks', $offset));
                $semanas[$lunes->format('Y-m-d')] = $lunes;
            }
            $semanas[$lunesActual->format('Y-m-d')] = $lunesActual;
            ksort($semanas);
        }

        return [
            'fecha' => $fechaInicio,
            'esSemana' => $esSemana,
            'semanas' => $semanas,
            'semanaActual' => $lunesActual->format('Y-m-d'),
            'dias' => $dias,
            'valida' => $valida,
            'url' => $url,
            'error' => $error,
        ];
    }

    private function confirmarClase(int $adiestradorId, string $url, array $datos): string
    {
        $token = $datos['csrf'] ?? null;
        if (!is_string($token) || !isset($_SESSION['csrf_confirmar_clase'])
            || !hash_equals($_SESSION['csrf_confirmar_clase'], $token)) {
            http_response_code(403);
            return 'El formulario ha caducado. Vuelve a intentarlo.';
        }

        $reservaId = filter_var($datos['reserva_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($reservaId === false) {
            http_response_code(422);
            return 'Selecciona una reserva válida.';
        }
        if (!Reserva::confirmarPendiente($reservaId, $adiestradorId)) {
            http_response_code(409);
            return 'Esta reserva ya no está disponible para confirmar.';
        }

        $_SESSION['clase_confirmada'] = true;
        header('Location: ' . $url, true, 303);
        exit;
    }
}
