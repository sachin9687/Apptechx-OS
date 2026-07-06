<?php declare(strict_types=1);
namespace App\Middleware;
/** Role-Based Access Control Middleware — placeholder */
class RoleMiddleware implements MiddlewareInterface
{
    public function handle(mixed $request, callable $next): mixed { return $next($request); }
}
