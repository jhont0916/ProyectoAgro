<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\Producto;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ClientePedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::where('user_id', auth()->id())
            ->with('detalles.producto') // 👈 traemos detalles y productos
            ->latest()
            ->get();

        $pedidosCount = $pedidos->count();
        $productosCount = Producto::count();

        // Gastos totales sumando el total de cada pedido
        $gastosTotales = $pedidos->sum('total');

        return view('cliente.pedidos.index', compact(
            'pedidos',
            'pedidosCount',
            'gastosTotales',
            'productosCount'
        ));
    }

    public function create()
    {
        // Productores con productos
        $productores = User::whereHas('productos')->get();

        $pedidos = Pedido::where('user_id', auth()->id())
            ->with('detalles.producto')
            ->latest()
            ->get();

        $pedidosCount = $pedidos->count();
        $productosCount = Producto::count();

        $gastosTotales = $pedidos->sum('total');

        return view('cliente.pedidos.create', compact(
            'pedidos',
            'pedidosCount',
            'gastosTotales',
            'productosCount',
            'productores'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'productor_id' => 'required|exists:users,id',
            'productos' => 'required|array',
            'productos.*' => 'exists:productos,id',
            'cantidades' => 'required|array',
            'cantidades.*' => 'integer|min:1',
        ]);

        // Crear pedido
        $pedido = Pedido::create([
            'user_id' => Auth::id(),
            'productor_id' => $request->productor_id,
            'total' => 0, // se calculará después
        ]);

        $total = 0;

        // Recorrer productos y cantidades
        foreach ($request->productos as $index => $producto_id) {
            $producto = Producto::findOrFail($producto_id);
            $cantidad = $request->cantidades[$index];

            PedidoDetalle::create([
                'pedido_id' => $pedido->id,
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->precio,
            ]);

            $total += $producto->precio * $cantidad;
        }

        // Actualizar total del pedido
        $pedido->update(['total' => $total]);

        return redirect()->route('cliente.pedidos')->with('success', 'Pedido registrado con éxito.');
    }

    public function destroy(Pedido $pedido)
    {
        $this->authorizePedido($pedido);
        $pedido->delete();

        return redirect()->route('cliente.pedidos')->with('success', 'Pedido eliminado correctamente.');
    }

    private function authorizePedido(Pedido $pedido)
    {
        if ($pedido->user_id !== auth()->id()) {
            abort(403, 'No autorizado.');
        }
    }

   public function factura($id)
{
    $pedido = Pedido::with(['detalles.producto', 'user'])->findOrFail($id);

    // Verificar que pertenece al cliente
    if ($pedido->user_id !== auth()->id()) {
        abort(403, 'No autorizado.');
    }

    // Si nunca se ha generado la factura, guarda la fecha
    if (!$pedido->factura_fecha) {
        $pedido->factura_fecha = now();
        $pedido->save();
    }

    $data = [
        'cliente'  => $pedido->user->name,
        'detalles' => $pedido->detalles,
        'total'    => $pedido->total,
        // 👇 usamos la fecha almacenada, no la de created_at
        'fecha'    => $pedido->factura_fecha->format('d-m-Y'),
    ];

    $pdf = Pdf::loadView('cliente.factura', $data);

    return $pdf->stream('factura_'.$pedido->id.'.pdf');
}


}
