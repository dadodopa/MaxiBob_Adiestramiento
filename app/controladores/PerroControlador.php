<?php

declare(strict_types=1);

final class PerroControlador
{
    /** @return list<Perro> */
    public function listar(int $usuarioId): array
    {
        return Perro::listarPorDueno($usuarioId);
    }

    public function crear(int $usuarioId, ?array $datos): array
    {
        $_SESSION['csrf_crear_perro'] ??= bin2hex(random_bytes(32));
        $campos = ['nombre' => '', 'raza' => '', 'fecha_nacimiento' => ''];
        if ($datos === null) {
            return [$campos, null];
        }

        foreach (array_keys($campos) as $campo) {
            $valor = $datos[$campo] ?? '';
            $campos[$campo] = is_string($valor) ? trim($valor) : '';
        }

        try {
            $resultado = $this->guardar($usuarioId, $campos, $datos['csrf'] ?? null);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            return [$campos, 'No hemos podido guardar el perro. Inténtalo de nuevo más tarde.'];
        }

        if (is_int($resultado)) {
            $_SESSION['perro_creado_id'] = $resultado;
            unset($_SESSION['csrf_crear_perro']);
            header('Location: ?pagina=mis-perros#perro-' . $resultado, true, 303);
            exit;
        }

        return [$campos, $resultado];
    }

    private function guardar(int $usuarioId, array $campos, mixed $token): int|string
    {
        if (!is_string($token) || !hash_equals($_SESSION['csrf_crear_perro'], $token)) {
            http_response_code(403);
            return 'El formulario ha caducado. Vuelve a intentarlo.';
        }

        if (preg_match('/\A[^\p{Cc}]{1,100}\z/u', $campos['nombre']) !== 1) {
            return 'Escribe un nombre de entre 1 y 100 caracteres.';
        }
        if (!in_array($campos['raza'], Perro::RAZAS, true)) {
            return 'Selecciona una raza de la lista.';
        }

        $fechaNacimiento = $campos['fecha_nacimiento'];
        if ($fechaNacimiento !== '' && (
            preg_match('/\A([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})\z/', $fechaNacimiento, $partes) !== 1
            || !checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1])
            || $fechaNacimiento > date('Y-m-d')
        )) {
            return 'Introduce una fecha de nacimiento válida, de hoy o anterior.';
        }

        $perro = new Perro(
            $usuarioId,
            $campos['nombre'],
            $campos['raza'],
            $fechaNacimiento === '' ? null : $fechaNacimiento
        );

        return $perro->guardarNuevo();
    }
}
