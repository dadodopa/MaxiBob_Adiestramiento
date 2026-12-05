<?php

declare(strict_types=1);

final class AuthControlador
{
    public function iniciarSesion(array $datos): ?string
    {
        $token = $datos['csrf'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['csrf_login'], $token)) {
            http_response_code(403);
            return 'El formulario ha caducado. Vuelve a intentarlo.';
        }

        $email = $datos['email'] ?? null;
        $contrasena = $datos['contrasena'] ?? null;
        $error = 'El correo o la contraseña son incorrectos.';

        if (!is_string($email) || strlen($email) > 150
            || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)
            || !is_string($contrasena) || $contrasena === '') {
            return $error;
        }

        $usuario = Usuario::buscarPorEmail(trim($email));
        if ($usuario === null || !$usuario->verificarContrasena($contrasena)) {
            return $error;
        }

        $this->abrirSesion($usuario);

        return null;
    }

    public function registrar(array $campos, array $datos): ?string
    {
        $token = $datos['csrf'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['csrf_registro'], $token)) {
            http_response_code(403);
            return 'El formulario ha caducado. Vuelve a intentarlo.';
        }

        $contrasena = $datos['contrasena'] ?? null;
        if (preg_match('/\A.{1,100}\z/us', $campos['nombre']) !== 1
            || strlen($campos['email']) > 150
            || !filter_var($campos['email'], FILTER_VALIDATE_EMAIL)
            || preg_match('/\A.{0,100}\z/us', $campos['ciudad']) !== 1
            || !in_array($campos['rol'], ['dueno', 'adiestrador'], true)) {
            return 'Revisa el nombre, el correo, la ciudad y el tipo de cuenta.';
        }
        if (!$this->contrasenaValida($contrasena)) {
            return 'Usa una contraseña de al menos 8 caracteres y un máximo de 72 bytes.';
        }
        if (($datos['confirmar_contrasena'] ?? null) !== $contrasena) {
            return 'Las contraseñas no coinciden. Vuelve a escribirlas.';
        }
        $provincia = $campos['provincia'] ?? '';
        if ($provincia !== '' && !in_array($provincia, Usuario::PROVINCIAS, true)) {
            return 'Selecciona una provincia de la lista.';
        }

        try {
            $usuario = (new Usuario(
                $campos['nombre'],
                $campos['email'],
                password_hash($contrasena, PASSWORD_BCRYPT),
                $campos['rol'],
                $campos['ciudad'] === '' ? null : $campos['ciudad'],
                provincia: $provincia === '' ? null : $provincia
            ))->guardarNuevo();
        } catch (PDOException $exception) {
            if (($exception->errorInfo[1] ?? null) === 1062) {
                return 'Ya existe una cuenta con ese correo. Puedes iniciar sesión.';
            }
            throw $exception;
        }

        $this->abrirSesion($usuario);

        return null;
    }

    public function editarPerfil(Usuario $usuario, array $campos, array $datos): ?string
    {
        $token = $datos['csrf'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['csrf_perfil'], $token)) {
            http_response_code(403);
            return 'El formulario ha caducado. Vuelve a intentarlo.';
        }

        if (preg_match('/\A.{1,100}\z/us', $campos['nombre']) !== 1
            || strlen($campos['email']) > 150
            || !filter_var($campos['email'], FILTER_VALIDATE_EMAIL)
            || preg_match('/\A.{0,100}\z/us', $campos['ciudad']) !== 1) {
            return 'Revisa el nombre, el correo y la ciudad.';
        }
        if ($campos['provincia'] !== '' && !in_array($campos['provincia'], Usuario::PROVINCIAS, true)) {
            return 'Selecciona una provincia de la lista.';
        }
        if ($campos['email'] !== $usuario->email) {
            $contrasena = $datos['contrasena_actual'] ?? null;
            if (!is_string($contrasena) || !$usuario->verificarContrasena($contrasena)) {
                return 'Introduce tu contraseña actual para cambiar el correo.';
            }
        }

        try {
            $usuario->actualizarPerfil(
                $campos['nombre'],
                $campos['email'],
                $campos['ciudad'] === '' ? null : $campos['ciudad'],
                $campos['provincia'] === '' ? null : $campos['provincia']
            );
        } catch (PDOException $exception) {
            if (($exception->errorInfo[1] ?? null) === 1062) {
                return 'Ese correo ya está en uso.';
            }
            throw $exception;
        }

        $_SESSION['usuario_nombre'] = $campos['nombre'];
        $_SESSION['perfil_guardado'] = true;

        return null;
    }

    public function cambiarContrasena(Usuario $usuario, array $datos): ?string
    {
        $token = $datos['csrf'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['csrf_contrasena'], $token)) {
            http_response_code(403);
            return 'El formulario ha caducado. Vuelve a intentarlo.';
        }

        $actual = $datos['contrasena_actual'] ?? null;
        if (!is_string($actual) || !$usuario->verificarContrasena($actual)) {
            return 'La contraseña actual es incorrecta.';
        }

        $nueva = $datos['contrasena_nueva'] ?? null;
        if (!$this->contrasenaValida($nueva)) {
            return 'Usa una contraseña de al menos 8 caracteres y un máximo de 72 bytes.';
        }
        if (($datos['confirmar_contrasena'] ?? null) !== $nueva) {
            return 'Las contraseñas nuevas no coinciden.';
        }

        if (!$usuario->actualizarContrasena(password_hash($nueva, PASSWORD_BCRYPT))) {
            return 'La contraseña ha cambiado. Introduce la contraseña actual y vuelve a intentarlo.';
        }

        unset($_SESSION['csrf_contrasena']);
        $_SESSION['contrasena_guardada'] = true;

        return null;
    }

    private function contrasenaValida(mixed $contrasena): bool
    {
        return is_string($contrasena) && strlen($contrasena) <= 72
            && !str_contains($contrasena, "\0") && preg_match('/\A.{8,}\z/us', $contrasena) === 1;
    }

    private function abrirSesion(Usuario $usuario): void
    {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario->id;
        $_SESSION['usuario_nombre'] = $usuario->nombre;
        $_SESSION['usuario_rol'] = $usuario->rol;
        unset($_SESSION['csrf_login'], $_SESSION['csrf_registro'], $_SESSION['csrf_perfil'],
            $_SESSION['csrf_contrasena'], $_SESSION['contrasena_guardada'], $_SESSION['perfil_guardado'],
            $_SESSION['csrf_cancelar_reserva'], $_SESSION['reserva_cancelada'],
            $_SESSION['csrf_gestion_clases'], $_SESSION['clase_borrada']);
    }
}
