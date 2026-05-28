<?php

return [
    'default'     => env('DB_CONNECTION', 'mysql'),
    'connections' => [
        'mysql' => [
            'driver'    => 'mysql',
            'host'      => env('DB_HOST', '127.0.0.1'),
            'port'      => env('DB_PORT', 3306),
            'database'  => env('DB_DATABASE', 'zeus'),
            'username'  => env('DB_USERNAME', 'root'),
            'password'  => env('DB_PASSWORD', ''),
            'charset'   => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix'    => env('DB_PREFIX', ''),
            'strict'    => true,
            'engine'    => NULL,
            'options'   => [
                PDO::ATTR_EMULATE_PREPARES => false, // Must be false for Swoole and Swow drivers.
            ],
            'pool'      => [
                'max_connections'    => (int) env('DB_MAX_CONNECTIONS', 64),
                'min_connections'    => (int) env('DB_MIN_CONNECTIONS', 2),
                'wait_timeout'       => (int) env('DB_WAIT_TIMEOUT', 15),
                'idle_timeout'       => (int) env('DB_IDLE_TIMEOUT', 60),
                'heartbeat_interval' => (int) env('DB_HEARTBEAT_INTERVAL', 5)
            ],
        ],
    ],
];
