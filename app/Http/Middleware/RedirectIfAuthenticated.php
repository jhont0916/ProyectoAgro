<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Si ya está autenticado, redirigir según su rol
                $user = Auth::user();

                if ($user->role === 'cliente') {
                    return redirect()->route('cliente.dashboard');
                }

                if ($user->role === 'productor') {
                    return redirect()->route('dashboard');
                }
                if ($user->role === 'admin') {
                    return redirect()->route('admin.dashboard');
                }

                // Si no tiene rol definido, lo mandamos a /
                return redirect('/');
            }
        }

        return $next($request);
    }
}
