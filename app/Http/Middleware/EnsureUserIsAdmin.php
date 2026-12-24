<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Allow the request only for authenticated users with the admin role.
     * Guests are handled by the `auth` middleware that runs before this one.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isAdmin(), 403, 'You are not authorized to access the admin area.');

        return $next($request);
    }
}
