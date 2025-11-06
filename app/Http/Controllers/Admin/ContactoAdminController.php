<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contacto;
use Illuminate\Http\Request;

class ContactoAdminController extends Controller
{
    
    // Mostrar lista de mensajes
    public function index()
    {
        $contactos = Contacto::latest()->paginate(10); // paginación de 10 en 10
        return view('admin.contactos.index', compact('contactos'));
    }

    // Ver un mensaje específico
    public function show(Contacto $contacto)
    {
        return view('admin.contactos.show', compact('contacto'));
    }
    public function update(Request $request, Contacto $contacto)
{
    $request->validate([
        'respuesta' => 'nullable|string',
        'respondido' => 'nullable|boolean',
    ]);

    $contacto->update([
        'respuesta' => $request->input('respuesta'),
        'respondido' => $request->has('respondido'),
    ]);

     // --- Construir mensaje ---
    $mensaje = "Hola {$contacto->names},\n\n";
    $mensaje .= "Tu mensaje: \"{$contacto->mensaje}\"\n\n";
    $mensaje .= "Respuesta: {$request->input('respuesta')}\n\n";
    $mensaje .= "Gracias por contactarnos.";

    // 1️⃣ Si tiene correo, le enviamos la respuesta por email
    if (!empty($contacto->email)) {
        Mail::to($contacto->email)->send(new RespuestaContacto($contacto));

         return redirect()->route('admin.contactos.show', $contacto)
                         ->with('success', 'Respuesta guardada y enviada por correo.');
    }
    // 2️⃣ Si no tiene correo, y sí tiene teléfono, generamos link de WhatsApp
     // --- Verificar número ---
     // --- Verificar número ---
    if ($contacto->telefono) {
        // Limpiar caracteres no numéricos
        $phone = preg_replace('/\D/', '', $contacto->telefono);

        // Si tiene 10 dígitos, asumimos que es de Colombia y le agregamos el indicativo +57
        if (strlen($phone) == 10) {
            $phone = "57{$phone}";
        }

        // Armar URL de WhatsApp
        $whatsappUrl = "https://wa.me/{$phone}?text=" . urlencode($mensaje);

        // Redirigir para abrir WhatsApp Web/App
        return redirect()->away($whatsappUrl);
    }

     // 3️⃣ Si no hay ni correo ni teléfono
    return redirect()->route('admin.contactos.show', $contacto)
                     ->with('success', 'Respuesta guardada, pero no se pudo enviar (falta email o teléfono).');

}

    // (Opcional) Eliminar un mensaje
    public function destroy(Contacto $contacto)
    {
        $contacto->delete();
        return redirect()->route('admin.contactos.index')
                         ->with('success', 'Mensaje eliminado correctamente.');
    }

    public function __construct()
{
    $this->middleware(function ($request, $next) {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect('/'); // Si no es admin, al home
        }
        return $next($request);
    });
}
    
}
