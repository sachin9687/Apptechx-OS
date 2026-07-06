<?php declare(strict_types=1);
namespace App\Middleware;
/** Tenant Resolver Middleware — placeholder */
class TenantMiddleware implements MiddlewareInterface
{
    public function handle(mixed $request, callable $next): mixed { return $next($request); }
}
