<?php

declare(strict_types=1);

/**
 * Apptechx Business OS — Application Bootstrap
 *
 * Registers the autoloader and initialises the application kernel.
 * No business logic lives here.
 *
 * @package ApptechxOS
 * @version 1.0.0
 */

// ── Autoloader ────────────────────────────────────────────────────────────────
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/Helpers/helpers.php';

// ── Environment Loader ────────────────────────────────────────────────────────
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (strpos($line, '=') !== false) {
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            // Strip wrapping quotes
            if (str_starts_with($value, '"') && str_ends_with($value, '"')) {
                $value = substr($value, 1, -1);
            } elseif (str_starts_with($value, "'") && str_ends_with($value, "'")) {
                $value = substr($value, 1, -1);
            }
            $_ENV[$key] = $value;
            putenv("{$key}={$value}");
        }
    }
}

// ── Service Container Registry ────────────────────────────────────────────────
class Container
{
    private static array $services = [];

    public static function set(string $name, mixed $service): void
    {
        self::$services[$name] = $service;
    }

    public static function get(string $name): mixed
    {
        return self::$services[$name] ?? null;
    }
}

// ── Database Setup ────────────────────────────────────────────────────────────
$dbConfig = require __DIR__ . '/config/database.php';
$mysql = $dbConfig['connections'][$dbConfig['default']] ?? null;

if ($mysql) {
    try {
        $dsn = "mysql:host={$mysql['host']};port={$mysql['port']};dbname={$mysql['database']};charset={$mysql['charset']}";
        $pdo = new PDO($dsn, $mysql['username'], $mysql['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        Container::set('db', $pdo);
    } catch (PDOException $e) {
        // In local/testing mode, we can catch it or let it fail gracefully.
        // For CLI or setup phase, we might not have the DB running yet.
    }
}

// ── Session Init with DB Handler ──────────────────────────────────────────────
if (PHP_SESSION_STATUS === PHP_SESSION_NONE) {
    if (Container::get('db')) {
        $handler = new App\Helpers\DatabaseSessionHandler(Container::get('db'));
        session_set_save_handler($handler, true);
    }
    session_start();
}
