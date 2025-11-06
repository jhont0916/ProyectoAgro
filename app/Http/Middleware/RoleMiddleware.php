<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Maneja la solicitud entrante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role  El rol permitido
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

         $user = Auth::user();

        // Si el rol del usuario NO coincide con el requerido
        if ($user->role !== $role) {
            // 🚨 En lugar de redirigir a otro dashboard, lo mandamos al inicio
            return redirect('/');
        }

        return $next($request);
    }
}
