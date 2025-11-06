<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contacto;

class ContactoController extends Controller
{
    public function index()
{
    $mensajes = Contacto::latest()->get();
    return view('admin.contactos.index', compact('mensajes'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nombres' => ['required','string','max:255'],
            'telefono' => ['nullable','string','max:50'],
            'correo' => ['required','email','max:255'],
            'mensaje' => ['required','string','max:5000'],
        ]);

        Contacto::create([
            'nombres' => $request->nombres,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'mensaje' => $request->mensaje,
        ]);

        return redirect()->back()->with('success', 'Tu mensaje ha sido enviado correctamente.');
    }
}
