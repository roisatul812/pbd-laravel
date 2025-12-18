<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $expectedRole)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // role user di database = kolom idrole
        $currentUserRole = Auth::user()->idrole;

        // expectedRole berasal dari route → string, ubah ke integer
        if ((int)$currentUserRole !== (int)$expectedRole) {
            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}
