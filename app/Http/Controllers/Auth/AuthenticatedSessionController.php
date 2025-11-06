<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Mostrar la vista de login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Manejar inicio de sesión
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Validar credenciales y autenticar
        $request->authenticate();

        $request->session()->regenerate();

// Redirigir según el rol
$user = Auth::user();

// Primero validar si es admin
if ($user->role === "admin") {
    return redirect()->route('admin.dashboard');
}

if ($user->role === 'cliente') {
    return redirect()->route('cliente.dashboard');
}

if ($user->role === 'productor') {
    return redirect()->route('dashboard');
}

// Fallback
return redirect()->route('casa'); // fallback si no tiene rol
    }

    /**
     * Cerrar sesión
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
