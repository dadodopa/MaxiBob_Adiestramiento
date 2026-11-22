<?php

declare(strict_types=1);

return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3307',
    'nombre' => getenv('DB_NAME') ?: 'maxnbob',
    'usuario' => getenv('DB_USER') ?: 'root',
    'contrasena' => (string) getenv('DB_PASSWORD'),
];

