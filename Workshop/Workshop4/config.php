<?php

return [
    'host' => getenv('DB_HOST') ?: (PHP_SAPI === 'cli-server' ? '127.0.0.1' : 'localhost'),
    'port' => getenv('DB_PORT') ?: (PHP_SAPI === 'cli-server' ? '3307' : null),
    'database' => getenv('DB_NAME') ?: 'np03cs4a250009',
    'username' => getenv('DB_USER') ?: 'np03cs4a250009',
    'password' => getenv('DB_PASSWORD') ?: '2QPNPc3Bpowndn',
];
