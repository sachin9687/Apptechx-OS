<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Services\AuthService;

/**
 * Authentication Guard Middleware
 *
 * Ensures only authenticated users can access the route.
 */
class AuthMiddleware implements MiddlewareInterface
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    /**
     * Handle the incoming request.
     */
    public function handle(mixed $request, callable $next): mixed
    {
        if (!$this->auth->check()) {
            // Check if request expects JSON
            $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

            if (stripos($accept, 'application/json') !== false || stripos($contentType, 'application/json') !== false) {
                http_response_code(419);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Unauthenticated session. Please log in.']);
                exit;
            }

            redirect('/login');
        }

        return $next($request);
    }
}
