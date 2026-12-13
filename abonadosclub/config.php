<?php

    declare(strict_types=1);

    return [
        'db' => [
            'host' => getenv('DB_HOST') ?: '10.34.18.180',
            'port' => (int) (getenv('DB_PORT') ?: 3306),
            'name' => getenv('DB_NAME') ?: 'abonados_club',
            'user' => getenv('DB_USER') ?: 'consultas',
            'password' => getenv('DB_PASSWORD') ?: 'Consultas2627#',
        ],
    ];

