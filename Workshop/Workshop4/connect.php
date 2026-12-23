<?php
$config = require __DIR__ . '/config.php';

if (is_array($config)) {
    $host = $config['host'] ?? (PHP_SAPI === 'cli-server' ? '127.0.0.1' : 'localhost');
    $port = $config['port'] ?? null;
    $db = $config['database'] ?? 'np03cs4a250009';
    $user = $config['username'] ?? getenv('DB_USER');
    $pass = $config['password'] ?? getenv('DB_PASSWORD');
    $hostPart = $port ? $host . ';port=' . $port : $host;
    $dsn = "mysql:host=$hostPart;dbname=$db;charset=utf8mb4";
} else {
    require __DIR__ . '/config.php';
}

if (!is_string($user) || $user === '' || !is_string($pass)) {
    exit('Set the database username and password in config.php or DB_USER and DB_PASSWORD.');
}

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    exit('Something went wrong. Please try again.');
}
