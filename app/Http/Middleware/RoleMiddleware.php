<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roleId): Response
    {
        $user = $request->user();

        if (! $user || (int) $user->role_id !== (int) $roleId) {
            abort(403, 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}
