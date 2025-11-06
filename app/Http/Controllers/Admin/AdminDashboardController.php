<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Contacto;
use App\Models\Pedido; // si tienes pedidos en tu app

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        // Solo permite acceso a usuarios autenticados con rol admin
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || auth()->user()->role !== 'admin') {
                return redirect('/'); // redirige al home si no es admin
            }
            return $next($request);
        });
    }

    public function index()
    {
        // Ejemplo de estadísticas
        $usuarios = User::count();
        $mensajes = Contacto::count();
        $pedidos = class_exists(Pedido::class) ? Pedido::count() : 0;

        return view('admin.dashboard', compact('usuarios', 'mensajes', 'pedidos'));
    }
}
