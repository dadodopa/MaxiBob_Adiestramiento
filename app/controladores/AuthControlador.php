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

        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario->id;
        $_SESSION['usuario_nombre'] = $usuario->nombre;
        $_SESSION['usuario_rol'] = $usuario->rol;
        unset($_SESSION['csrf_login']);

        return null;
    }
}
