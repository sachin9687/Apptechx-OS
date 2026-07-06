<?php declare(strict_types=1);
namespace App\Middleware;
/** Middleware Interface — placeholder */
interface MiddlewareInterface
{
    public function handle(mixed $request, callable $next): mixed;
}
