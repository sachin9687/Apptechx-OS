<?php

declare(strict_types=1);

/**
 * Global Helper Functions
 */

if (!function_exists('db')) {
    /**
     * Get the PDO database connection instance.
     */
    function db(): PDO
    {
        $db = Container::get('db');
        if (!$db instanceof PDO) {
            throw new \RuntimeException('Database connection is not initialized.');
        }
        return $db;
    }
}

if (!function_exists('session')) {
    /**
     * Get or set session values.
     */
    function session(?string $key = null, mixed $value = null): mixed
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($key === null) {
            return $_SESSION;
        }

        if ($value === null) {
            return $_SESSION[$key] ?? null;
        }

        $_SESSION[$key] = $value;
        return $value;
    }
}

if (!function_exists('request')) {
    /**
     * Retrieve input data from the request.
     */
    function request(?string $key = null, mixed $default = null): mixed
    {
        static $input = null;

        if ($input === null) {
            $input = array_merge($_GET, $_POST);
            
            // Check for JSON input
            $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
            if (stripos($contentType, 'application/json') !== false) {
                $raw = file_get_contents('php://input');
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $input = array_merge($input, $decoded);
                }
            }
        }

        if ($key === null) {
            return $input;
        }

        return $input[$key] ?? $default;
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect to a given path and terminate execution.
     */
    function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('view')) {
    /**
     * Render a view file.
     */
    function view(string $path, array $data = []): void
    {
        $baseDir = __DIR__ . '/../../resources/views/';
        $file = realpath($baseDir . str_replace('.', '/', $path) . '.php');

        if ($file && str_starts_with($file, realpath($baseDir))) {
            extract($data);
            require $file;
        } else {
            throw new \InvalidArgumentException("View [{$path}] not found.");
        }
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Generate or fetch the CSRF token.
     */
    function csrf_token(): string
    {
        $token = session('_token');
        if (!$token) {
            $token = bin2hex(random_bytes(32));
            session('_token', $token);
        }
        return $token;
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Generate HTML input for CSRF protection.
     */
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . htmlspecialchars(csrf_token()) . '">';
    }
}

if (!function_exists('render_theme')) {
    /**
     * Render layout utilizing the SOLID BuilderEngine.
     *
     * @param int|array $page Input Page ID or raw layout array
     */
    function render_theme(int|array $page): void
    {
        $engine = new \App\Engine\BuilderEngine();
        if (is_array($page)) {
            $engine->render($page);
        } else {
            // In a real database call, we'd render from page ID
            // Here, we just retrieve from database or fall back to default
            try {
                $engine->renderPage((int)$page);
            } catch (\Exception $e) {
                // If it fails, fallback to rendering the session cached array
                $layout = session('editor_layout');
                if (is_array($layout)) {
                    $engine->render($layout);
                }
            }
        }
    }
}

