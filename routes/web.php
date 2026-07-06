<?php

declare(strict_types=1);

use App\Controllers\Auth\LoginController;
use App\Controllers\Auth\RegisterController;
use App\Controllers\Auth\PasswordResetController;
use App\Controllers\Tenant\DashboardController;

/**
 * Platform Routing Registry & Dispatcher
 */
class Router
{
    private static array $routes = [];

    /**
     * Register a GET route.
     */
    public static function get(string $path, array $handler): void
    {
        self::$routes['GET'][$path] = $handler;
    }

    /**
     * Register a POST route.
     */
    public static function post(string $path, array $handler): void
    {
        self::$routes['POST'][$path] = $handler;
    }

    /**
     * Dispatch the current request to matching controller.
     */
    public static function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        // Custom path cleanups (trailing slash except root)
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }

        $handler = self::$routes[$method][$path] ?? null;

        if ($handler) {
            [$controllerClass, $methodName] = $handler;

            // Simple route middleware simulation
            if ($path === '/dashboard') {
                $middleware = new App\Middleware\AuthMiddleware();
                $middleware->handle(null, function() use ($controllerClass, $methodName) {
                    $controller = new $controllerClass();
                    $controller->$methodName();
                });
            } else {
                $controller = new $controllerClass();
                $controller->$methodName();
            }
        } else {
            if ($path === '/') {
                redirect('/login');
            }
            
            http_response_code(404);
            view('errors.404', [
                'title' => 'Page Not Found'
            ]);
        }
    }
}

// ── Auth Routes ──────────────────────────────────────────────────────────────
Router::get('/login', [LoginController::class, 'showLoginForm']);
Router::post('/login', [LoginController::class, 'login']);
Router::post('/logout', [LoginController::class, 'logout']);

Router::get('/register', [RegisterController::class, 'showRegistrationForm']);
Router::post('/register', [RegisterController::class, 'register']);

Router::get('/password/forgot', [PasswordResetController::class, 'showLinkRequestForm']);
Router::post('/password/forgot', [PasswordResetController::class, 'sendResetLinkEmail']);
Router::get('/password/reset', [PasswordResetController::class, 'showResetForm']);
Router::post('/password/reset', [PasswordResetController::class, 'reset']);

// ── Tenant Scoped Routes ──────────────────────────────────────────────────────
Router::get('/dashboard', [DashboardController::class, 'index']);

// ── Platform Admin Routes ─────────────────────────────────────────────────────
Router::get('/admin/dashboard', [\App\Controllers\Admin\AdminDashboardController::class, 'index']);

// ── Visual Website Builder Routes ─────────────────────────────────────────────
Router::get('/editor', [\App\Controllers\Tenant\EditorController::class, 'index']);
Router::post('/editor/save', [\App\Controllers\Tenant\EditorController::class, 'save']);
Router::post('/editor/generate', [\App\Controllers\Tenant\EditorController::class, 'generate']);
Router::post('/editor/render', [\App\Controllers\Tenant\EditorController::class, 'render']);
Router::post('/editor/properties', [\App\Controllers\Tenant\EditorController::class, 'properties']);
Router::post('/editor/theme', [\App\Controllers\Tenant\EditorController::class, 'theme']);
Router::post('/editor/history', [\App\Controllers\Tenant\EditorController::class, 'history']);
Router::post('/editor/history/restore', [\App\Controllers\Tenant\EditorController::class, 'restore']);
Router::post('/editor/library', [\App\Controllers\Tenant\EditorController::class, 'library']);
Router::post('/editor/library/favorite', [\App\Controllers\Tenant\EditorController::class, 'favorite']);
Router::post('/editor/library/recent', [\App\Controllers\Tenant\EditorController::class, 'recent']);
