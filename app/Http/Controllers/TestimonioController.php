<?php

namespace App\Http\Controllers;

use App\Models\Testimonio;
use Illuminate\Http\Request;

class TestimonioController extends Controller
{
    // Guardar un testimonio desde el formulario
    public function store(Request $request)
{
     $request->validate([
        'nombre' => 'required|string|max:255',
        'empresa' => 'nullable|string|max:255',
        'cargo' => 'nullable|string|max:255',
        'testimonio' => 'required|string',
        'mejoras' => 'nullable|string',
    ]);

    Testimonio::create([
        'nombre' => $request->nombre,
        'empresa' => $request->empresa,
        'cargo' => $request->cargo,
        'testimonio' => $request->testimonio,
        'mejoras' => $request->mejoras,
    ]);

    return redirect()->back()->with('success', '✅ ¡Gracias por tu testimonio! Ha sido enviado correctamente.');
}

    // Mostrar testimonios en el dashboard del admin
    public function index()
    {
        $testimonios = Testimonio::latest()->get();
        return view('admin.testimonios.index', compact('testimonios'));
    }
}
