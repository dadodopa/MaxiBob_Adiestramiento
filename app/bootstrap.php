<?php

declare(strict_types=1);

require_once __DIR__ . '/core/Conexion.php';

spl_autoload_register(static function (string $clase): void {
    if (!preg_match('/\A[A-Z][A-Za-z0-9_]*\z/', $clase)) {
        return;
    }

    $archivo = __DIR__ . '/modelos/' . $clase . '.php';

    if (is_file($archivo)) {
        require_once $archivo;
    }
});
