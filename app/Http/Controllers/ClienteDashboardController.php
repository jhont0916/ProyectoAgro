<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Producto;
use App\Models\User;
use App\Models\Pedido;

class ClienteDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
{
    $userId = auth()->id();

    // Productos disponibles
    $productosCount = \App\Models\Producto::count();

    // Pedidos del usuario
    $pedidos = \App\Models\Pedido::with('detalles.producto')
                ->where('user_id', $userId)
                ->latest()
                ->take(5)
                ->get();

    // Cantidad de pedidos
    $pedidosCount = \App\Models\Pedido::where('user_id', $userId)->count();

    // 👇 Aquí el total de gastos (sumar todos los totales de los pedidos del cliente)
    $gastosTotales = \App\Models\Pedido::where('user_id', $userId)->sum('total');

    return view('cliente.dashboard', compact(
        'productosCount',
        'pedidos',
        'pedidosCount',
        'gastosTotales'
    ));
}
    
}
