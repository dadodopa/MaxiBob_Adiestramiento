<?php

declare(strict_types=1);

final class ServicioControlador
{
    public function listar(mixed $busqueda = null, mixed $provincia = null): array
    {
        $busqueda = is_string($busqueda) ? mb_substr(trim($busqueda), 0, 120, 'UTF-8') : '';
        $provincias = Servicio::listarProvinciasActivas();
        $provincia = is_string($provincia) && in_array($provincia, $provincias, true) ? $provincia : '';

        return [Servicio::listarActivos($busqueda, $provincia), $provincias, $busqueda, $provincia];
    }

    public function misClases(): ?array
    {
        $adiestradorId = $this->adiestradorActual();
        if ($adiestradorId === null) {
            return null;
        }

        $_SESSION['csrf_gestion_clases'] ??= bin2hex(random_bytes(32));
        return Servicio::listarPorAdiestrador($adiestradorId);
    }

    public function crearClase(?array $datos): ?array
    {
        $adiestradorId = $this->adiestradorActual();
        if ($adiestradorId === null) {
            return null;
        }

        $campos = ['nombre' => '', 'descripcion' => '', 'precio' => '', 'duracion' => ''];
        return $this->procesarFormularioClase($adiestradorId, $campos, $datos);
    }

    public function editarClase(mixed $servicioId, ?array $datos): ?array
    {
        $adiestradorId = $this->adiestradorActual();
        if ($adiestradorId === null) {
            return null;
        }

        $id = filter_var($servicioId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $servicio = $id === false ? null : Servicio::buscarPorAdiestrador($id, $adiestradorId);
        if ($servicio === null) {
            http_response_code(404);
            return [null, 'No se ha encontrado esa clase.'];
        }

        $campos = [
            'nombre' => $servicio['nombre'],
            'descripcion' => $servicio['descripcion'] ?? '',
            'precio' => (string) $servicio['precio'],
            'duracion' => (string) $servicio['duracion_minutos'],
        ];
        return $this->procesarFormularioClase($adiestradorId, $campos, $datos, $id);
    }

    public function borrarClase(array $datos): string
    {
        $adiestradorId = $this->adiestradorActual();
        if ($adiestradorId === null) {
            return 'Inicia sesión con tu cuenta de adiestrador para borrar una clase.';
        }
        if (!$this->tokenClaseValido($datos, 'csrf_gestion_clases')) {
            http_response_code(403);
            return 'El formulario ha caducado. Vuelve a intentarlo.';
        }

        $id = filter_var($datos['servicio_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            http_response_code(422);
            return 'Selecciona una clase válida.';
        }
        if (!Servicio::retirarPorAdiestrador($id, $adiestradorId)) {
            http_response_code(404);
            return 'No se ha encontrado esa clase.';
        }

        $_SESSION['clase_borrada'] = true;
        header('Location: ?pagina=clases', true, 303);
        exit;
    }

    private function procesarFormularioClase(int $adiestradorId, array $campos, ?array $datos, ?int $servicioId = null): array
    {
        $claveCsrf = $servicioId === null ? 'csrf_crear_clase' : 'csrf_gestion_clases';
        $_SESSION[$claveCsrf] ??= bin2hex(random_bytes(32));
        if ($datos === null) {
            return [$campos, null];
        }

        foreach (array_keys($campos) as $campo) {
            $valor = $datos[$campo] ?? '';
            $campos[$campo] = is_string($valor) ? trim($valor) : '';
        }
        if (!$this->tokenClaseValido($datos, $claveCsrf)) {
            http_response_code(403);
            return [$campos, 'El formulario ha caducado. Vuelve a intentarlo.'];
        }

        $precio = str_replace(',', '.', $campos['precio']);
        $duracion = filter_var($campos['duracion'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
        $error = match (true) {
            preg_match('/\A[^\p{Cc}]{1,120}\z/u', $campos['nombre']) !== 1
                || preg_match('/[^\p{Z}\s]/u', $campos['nombre']) !== 1 => 'Escribe un nombre de entre 1 y 120 caracteres.',
            strlen($campos['descripcion']) > 65535 || !mb_check_encoding($campos['descripcion'], 'UTF-8') => 'Reduce la descripción o revisa sus caracteres.',
            preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $precio) !== 1 => 'Introduce un precio entre 0 y 99.999.999,99 € con hasta dos decimales.',
            $duracion === false => 'Introduce una duración entera de entre 1 y 65.535 minutos.',
            default => null,
        };
        if ($error !== null) {
            http_response_code(422);
            return [$campos, $error];
        }

        try {
            $clase = new Servicio(
                $adiestradorId,
                $campos['nombre'],
                $precio,
                $campos['descripcion'] === '' ? null : $campos['descripcion'],
                $duracion
            );
            if ($servicioId === null) {
                $clase->guardarNuevo();
            } elseif (!$clase->actualizar($servicioId)) {
                http_response_code(404);
                return [null, 'No se ha encontrado esa clase.'];
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            return [$campos, 'No hemos podido guardar la clase. Inténtalo más tarde.'];
        }

        $_SESSION['clase_guardada'] = true;
        if ($servicioId === null) {
            unset($_SESSION['csrf_crear_clase']);
        }
        header('Location: ?pagina=clases', true, 303);
        exit;
    }

    private function tokenClaseValido(array $datos, string $clave): bool
    {
        $token = $datos['csrf'] ?? null;
        return is_string($token) && isset($_SESSION[$clave]) && hash_equals($_SESSION[$clave], $token);
    }

    private function adiestradorActual(): ?int
    {
        if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? null) !== 'adiestrador') {
            http_response_code(403);
            return null;
        }

        return (int) $_SESSION['usuario_id'];
    }

    public function nuevaReserva(mixed $servicioId, mixed $fecha, mixed $perroId, ?array $datosPost = null): ?array
    {
        $id = filter_var($servicioId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $servicio = $id === false ? null : Servicio::buscarActivo($id);
        if ($servicio === null) {
            return null;
        }

        $datos = ['servicio' => $servicio, 'perros' => null];
        if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? null) !== 'dueno') {
            if ($datosPost !== null) {
                http_response_code(403);
                $datos['error'] = 'Accede con una cuenta de propietario para reservar.';
            }
            return $datos;
        }

        $zona = new DateTimeZone('Europe/Madrid');
        $ahora = new DateTimeImmutable('now', $zona);
        $hoy = $ahora->setTime(0, 0);
        $usuarioId = (int) $_SESSION['usuario_id'];
        $datos['perros'] = Perro::listarPorDueno($usuarioId);
        $datos['perroId'] = filter_var($perroId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $datos['error'] = null;
        $_SESSION['csrf_reserva'] ??= bin2hex(random_bytes(32));

        $dia = $this->validarFecha($fecha, $hoy);
        if ($fecha !== null && $dia === null) {
            $datos['error'] = 'Elige una fecha entre hoy y los próximos seis días.';
        }

        if ($datosPost !== null) {
            $datos['error'] = $this->confirmarReserva($usuarioId, $datos['perroId'], $servicio, $dia, $datosPost);
        }

        $datos['dias'] = [];
        for ($offset = 0; $offset < 7; $offset++) {
            $fechaConsulta = $hoy->modify('+' . $offset . ' days');
            $datos['dias'][$fechaConsulta->format('Y-m-d')] = Horario::obtenerHorasLibres(
                (int) $servicio['adiestrador_id'], (int) $servicio['duracion_minutos'], $fechaConsulta, $ahora
            );
        }

        $datos['fecha'] = $dia?->format('Y-m-d') ?? $hoy->format('Y-m-d');
        if ($dia === null) {
            foreach ($datos['dias'] as $fechaDisponible => $horas) {
                if ($horas !== []) {
                    $datos['fecha'] = $fechaDisponible;
                    break;
                }
            }
        }
        $datos['horas'] = $datos['dias'][$datos['fecha']];

        return $datos;
    }

    private function validarFecha(mixed $fecha, DateTimeImmutable $hoy): ?DateTimeImmutable
    {
        if (!is_string($fecha) || preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $fecha) !== 1) {
            return null;
        }

        $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha, $hoy->getTimezone());
        return $dia !== false && $dia->format('Y-m-d') === $fecha && $dia >= $hoy && $dia <= $hoy->modify('+6 days')
            ? $dia : null;
    }

    private function confirmarReserva(int $usuarioId, int|false $perroId, array $servicio, ?DateTimeImmutable $dia, array $datos): string
    {
        $token = $datos['csrf'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['csrf_reserva'], $token)) {
            http_response_code(403);
            return 'El formulario ha caducado. Vuelve a intentarlo.';
        }
        if ($perroId === false || $dia === null || !is_string($datos['hora'] ?? null)) {
            http_response_code(422);
            return 'Selecciona un perro, una fecha y una hora.';
        }

        try {
            Reserva::reservar($usuarioId, $perroId, $servicio, $dia, $datos['hora']);
        } catch (DomainException $exception) {
            http_response_code(409);
            return $exception->getMessage();
        }

        $_SESSION['reserva_guardada'] = true;
        unset($_SESSION['csrf_reserva']);
        header('Location: ?pagina=mis-reservas', true, 303);
        exit;
    }
}
