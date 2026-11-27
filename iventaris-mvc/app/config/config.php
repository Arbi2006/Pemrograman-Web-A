<?php

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__, 2));

function loadEnv(string $file): void
{
    if (!file_exists($file)) {
        return;
    }

    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$name, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, "\"'");
        $_ENV[$name] = $value;
        putenv($name . '=' . $value);
    }
}

loadEnv(ROOT_PATH . '/.env');

function env(string $key, mixed $default = null): mixed
{
    $val = $_ENV[$key] ?? getenv($key);
    if ($val === false || $val === null || $val === '') {
        return $default;
    }
    return $val;
}

define('APP_NAME', (string) env('APP_NAME', 'Inventory System'));
define('APP_ENV', (string) env('APP_ENV', 'local'));
define('APP_DEBUG', filter_var(env('APP_DEBUG', true), FILTER_VALIDATE_BOOLEAN));
define('BASEURL', rtrim((string) env('BASE_URL', 'http://localhost/inventaris-mvc/public'), '/'));
date_default_timezone_set((string) env('APP_TIMEZONE', 'Asia/Jakarta'));

define('DB_HOST', (string) env('DB_HOST', '127.0.0.1'));
define('DB_PORT', (string) env('DB_PORT', '3306'));
define('DB_NAME', (string) env('DB_NAME', 'db_inventory'));
define('DB_USER', (string) env('DB_USER', 'root'));
define('DB_PASS', (string) env('DB_PASS', ''));