<?php

use App\Database;

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../src/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

$appConfig = require __DIR__ . '/../config/app.php';

date_default_timezone_set($appConfig['timezone']);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function config(string $key, $default = null)
{
    static $config;

    if (!$config) {
        $config = require __DIR__ . '/../config/app.php';
    }

    return $config[$key] ?? $default;
}

function csrf_token(): string
{
    if (empty($_SESSION['_token'])) {
        $_SESSION['_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_token'];
}

function verify_csrf(string $token): bool
{
    return hash_equals($_SESSION['_token'] ?? '', $token);
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function asset(string $path): string
{
    return '/' . ltrim($path, '/');
}

function base_url(string $path = ''): string
{
    $base = config('base_url', '');
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function flash(string $key, ?string $message = null)
{
    if ($message === null) {
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $value;
    }

    $_SESSION['flash'][$key] = $message;
}
