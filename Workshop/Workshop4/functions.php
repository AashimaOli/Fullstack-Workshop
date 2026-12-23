<?php
declare(strict_types=1);

function db(): PDO
{
    static $connection = null;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $config = [];
    $configPath = __DIR__ . '/config.php';
    if (is_file($configPath)) {
        $config = require $configPath;
        if (!is_array($config)) {
            throw new RuntimeException('Workshop 2 config.php must return a database configuration array.');
        }
    }

    $database = $config['database'] ?? (getenv('DB_NAME') ?: 'np03cs4a250009');
    $username = $config['username'] ?? getenv('DB_USER');
    $password = $config['password'] ?? getenv('DB_PASSWORD');

    if (!is_string($database) || !preg_match('/\A[A-Za-z0-9_]+\z/', $database)) {
        throw new RuntimeException('The database name in config.php or DB_NAME is invalid.');
    }
    if (!is_string($username) || $username === '' || !is_string($password)) {
        throw new RuntimeException('Set the database username and password in config.php or DB_USER and DB_PASSWORD.');
    }

    $host = $config['host'] ?? (PHP_SAPI === 'cli-server' ? '127.0.0.1' : 'localhost');
    $port = $config['port'] ?? null;

    if (!is_string($host) && !is_int($host)) {
        throw new RuntimeException('The database host in config.php or DB_HOST is invalid.');
    }
    if ($port !== null && (!is_string($port) && !is_int($port))) {
        throw new RuntimeException('The database port in config.php or DB_PORT is invalid.');
    }

    $dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";
    if ($port !== null) {
        $dsn .= ";port=$port";
    }
    try {
        $connection = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 3,
        ]);
    } catch (PDOException $exception) {
        throw new RuntimeException(
            'Database connection unavailable. Start the phpMyAdmin MySQL tunnel/connection and verify the database credentials.',
            0,
            $exception
        );
    }

    return $connection;
}

function tableHasColumn(PDO $pdo, string $table, string $column): bool
{
    $tableName = preg_replace('/[^A-Za-z0-9_]/', '', $table);
    $columnName = preg_replace('/[^A-Za-z0-9_]/', '', $column);

    $statement = $pdo->prepare(
        'SELECT COUNT(*)
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table_name
           AND COLUMN_NAME = :column_name'
    );
    $statement->execute([
        'table_name' => $tableName,
        'column_name' => $columnName,
    ]);

    return (int) $statement->fetchColumn() > 0;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function inputString(mixed $value): string
{
    return is_string($value) ? trim($value) : '';
}

function currentYear(): string
{
    return date('Y');
}

function formatDuration(int $weeks): string
{
    return $weeks === 1 ? '1 week' : $weeks . ' weeks';
}

function getCoursesByLevel(array $courses, string $level): array
{
    return array_filter(
        $courses,
        static fn (array $course): bool => ($course['Level'] ?? '') === $level
    );
}

function getCourseSummaries(array $courses): array
{
    return array_map(
        static fn (array $course): string => $course['CourseName'] . ' (' . formatDuration((int) $course['DurationWeeks']) . ')',
        $courses
    );
}

function getTotalWeeks(array $courses): int
{
    return array_reduce(
        $courses,
        static fn (int $total, array $course): int => $total + (int) $course['DurationWeeks'],
        0
    );
}

function safeWebUrl(?string $url): ?string
{
    if ($url === null || filter_var($url, FILTER_VALIDATE_URL) === false) {
        return null;
    }

    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true) ? $url : null;
}

function thumbnailUrl(?string $filename): ?string
{
    if ($filename === null || !preg_match('/\Auploads\/[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $filename)) {
        return null;
    }

    return $filename;
}

function startSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrfToken(): string
{
    startSession();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validCsrfToken(mixed $token): bool
{
    startSession();
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function saveThumbnail(mixed $file): ?string
{
    if (!is_array($file)) {
        throw new InvalidArgumentException('The image upload is invalid.');
    }

    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (is_int($file['error']) && in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        throw new InvalidArgumentException('Choose an image that is no larger than 2 MB.');
    }

    if (!is_int($file['error']) || $file['error'] !== UPLOAD_ERR_OK
        || !isset($file['tmp_name']) || !is_string($file['tmp_name'])
        || !is_uploaded_file($file['tmp_name'])) {
        throw new InvalidArgumentException('The image could not be uploaded. Please try again.');
    }

    $actualSize = filesize($file['tmp_name']);
    if ($actualSize === false || $actualSize > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('Choose an image that is no larger than 2 MB.');
    }

    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($extensions[$mimeType])) {
        throw new InvalidArgumentException('Upload a JPG, PNG, or WEBP image.');
    }

    $uploadDirectory = __DIR__ . '/uploads';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        throw new RuntimeException('The upload directory could not be created.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
    if (!move_uploaded_file($file['tmp_name'], $uploadDirectory . '/' . $filename)) {
        throw new RuntimeException('The image could not be saved to the upload directory.');
    }

    return 'uploads/' . $filename;
}

function removeThumbnail(?string $filename): bool
{
    $safeFilename = thumbnailUrl($filename);
    if ($safeFilename === null) {
        return true;
    }

    $path = __DIR__ . '/' . $safeFilename;
    return !is_file($path) || unlink($path);
}
