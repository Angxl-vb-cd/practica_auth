<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Le pedimos el usuario directamente al Request (a VS Code le gusta más esto)
        /** @var \App\Models\User|null $user */
        $user = $request->user();

        // Verificamos si hay un usuario logueado y si tiene el rol
        if (!$user || !$user->hasRole($role)) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}

