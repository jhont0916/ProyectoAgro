<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Producto;
use App\Models\User;
use App\Models\Pedido;
use App\Models\Ventasp;
use App\Models\VentaspDetalle;

class DashboardController extends Controller
{
    public function __construct()
    {
        // Asegura que solo usuarios autenticados entren
        $this->middleware('auth');
    }

    public function index()
{
    $user = Auth::user();

    if ($user->role !== 'productor') {
        return redirect('/')->with('error', 'No tienes acceso al dashboard de productor.');
    }

    // Productos del productor
    $productos = Producto::where('user_id', $user->id)->get();

    // Ventas que contienen detalles de productos de este productor
    $ventasp = Ventasp::whereHas('detalles.producto', function ($q) use ($user) {
        $q->where('user_id', $user->id);
    })->with('detalles.producto')->get();

    // Ingresos totales sumando los subtotales de los detalles
    $totalIngresos = $ventasp->sum(function ($venta) {
        return $venta->detalles->sum(function ($detalle) {
            return ($detalle->cantidad ?? 0) * ($detalle->precio_unitario ?? 0);
        });
    });

    return view('dashboard', compact('productos', 'ventasp', 'totalIngresos'));
}

}   