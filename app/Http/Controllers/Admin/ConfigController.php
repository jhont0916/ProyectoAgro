<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ConfigController extends Controller
{
    // Mostrar vista de configuración
    public function edit()
    {
        $user = Auth::user();
        return view('admin.configuracion', compact('user'));
    }

    // Guardar cambios
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validación básica
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'telefono' => 'nullable|string|max:15',
            'password' => 'nullable|min:6',
        ]);

        // Actualizar datos
        $user->name = $request->name;
        $user->email = $request->email;
        $user->telefono = $request->telefono;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.configuracion.edit')->with('success', '✅ Configuración actualizada correctamente.');
    }
}
