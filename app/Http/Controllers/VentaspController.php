<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Ventasp;
use App\Models\VentaspDetalle;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class VentaspController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); 
    }

    public function index()
    {
        // Solo ventas de este productor y cargamos detalles + producto
        $ventasp = Ventasp::where('productor_id', Auth::id())
                    ->with('detalles.producto')
                    ->get();

        return view('ventasp.index', compact('ventasp'));
    }

    public function create()
    {
        // Solo los productos del productor autenticado
        $productos = Producto::where('user_id', Auth::id())->get();
        return view('ventasp.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente' => 'required|string|max:255',
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
        ]);

        // Guardar cabecera SIN fecha_factura
        $venta = Ventasp::create([
            'cliente'       => $request->cliente,
            'productor_id'  => Auth::id(),
            'total'         => 0,        
            'fecha_factura' => null,   // 👈 debe empezar en null
        ]);

        $total = 0;

        foreach ($request->productos as $prod) {
            $subtotal = $prod['cantidad'] * $prod['precio'];
            $total += $subtotal;

            VentaspDetalle::create([
                'ventasp_id'     => $venta->id,
                'producto_id'    => $prod['id'],
                'cantidad'       => $prod['cantidad'],
                'precio_unitario'=> $prod['precio'],
                'subtotal'       => $subtotal,
            ]);
        }

        $venta->update(['total' => $total]);

        return redirect()->route('ventasp.index')->with('success', 'Venta registrada correctamente.');
    }

    public function eliminar($id)
    {
        $venta = Ventasp::findOrFail($id);
        $venta->delete();

        return redirect()->route('ventasp.index')->with('success', 'Venta eliminada correctamente.');
    }

    public function factura($id)
    {
        $venta = Ventasp::with('detalles.producto')->findOrFail($id);

        if ($venta->productor_id !== Auth::id()) {
            abort(403);
        }

        // Si aún no tiene fecha_factura, se asigna ahora
        if (is_null($venta->fecha_factura)) {
            $venta->fecha_factura = now();
            $venta->save();
        }

        $data = [
            'id'       => $venta->id,
            'fecha'    => $venta->fecha_factura->format('d/m/Y H:i'),
            'cliente'  => $venta->cliente ?? 'Consumidor final',
            'productos'=> $venta->detalles,
            'total'    => $venta->total,
        ];

        $pdf = Pdf::loadView('ventasp.factura', $data);

        return $pdf->stream('factura_'.$venta->id.'.pdf');
    }
}
