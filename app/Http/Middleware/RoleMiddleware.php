<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (in_array($user->role->roleName ?? '', $roles)) {
            return $next($request);
        }

        // Not allowed here: send them to their own home page
        $home = $user->homeUrl();

        // Safety: avoid a redirect loop if their own home page is also blocked
        if (rtrim($home, '/') === rtrim($request->url(), '/')) {
            abort(403, 'You do not have access to this page.');
        }

        return redirect($home);
    }
}