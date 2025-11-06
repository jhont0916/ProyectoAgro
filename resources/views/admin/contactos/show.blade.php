<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/estilodashboardadmin.css')}}">
</head>
 <!-- Start Landing Page -->
    <div class="landing-page">
        <header>
            <div class="container">
                <div class="grupo-logo">
                    <img src="{{ asset('assets/Jhon Agro 1.png') }}" class="logo">
                    <span class="nombre-sitio">AgroCatatumbo</span>
                </div>
                <ul class="links">
                    <li><a href="{{ route('casa') }}">Inicio</a></li>
                    <li><a href="{{ route('productos') }}">Productos</a></li>
                    <li><a href="{{ route('sobrenosotros') }}">Sobre Nosotros</a></li>
                    <li><a href="{{ route('contacto') }}">Contacto</a></li>
                    <li><a href="{{ route('testimonios') }}">Testimonios</a></li>
                    <li><a href="{{ route('cliente.dashboard') }}">Acceso</a></li>
                    <li><a href="{{ route('register') }}">Registro</a></li>
                </ul>
            </div>
        </header>
    </div>
    <div class="admin-container">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <h2>Admin</h2>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a></li>
            <li><a href="{{ route('admin.contactos.index') }}">📩 Contactos</a></li>
            <li><a href="{{ route('admin.usuarios.index') }}">👥 Usuarios</a></li>
            <li><a href="{{ route('admin.testimonios.index') }}">⭐ Testimonios</a></li>
            <li><a href="{{ route('admin.configuracion.edit') }}">⚙️ Configuración</a></li>
        </ul>
    </aside>

    <!-- Contenido principal -->
    <main class="admin-main">
        <header class="admin-header">
            <h1>Dashboard Administrador</h1>
            <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn-logout">🚪 Cerrar sesión</button>
</form>
        </header>
<div class="container">
    <a href="{{ route('admin.contactos.index') }}">⬅ Volver</a>
    <h2>Mensaje #{{ $contacto->id }}</h2>

    <p><strong>Nombres:</strong> {{ $contacto->nombres }}</p>
    <p><strong>Correo:</strong> {{ $contacto->correo }}</p>
    <p><strong>Teléfono:</strong> {{ $contacto->telefono ?? '—' }}</p>
    <p><strong>Mensaje:</strong> {{ $contacto->mensaje }}</p>
    <p><strong>Fecha:</strong> {{ $contacto->created_at->format('d/m/Y H:i') }}</p>

    <hr>

    <form action="{{ route('admin.contactos.update',$contacto) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="respuesta">Respuesta:</label><br>
        <textarea name="respuesta" id="respuesta" rows="5" cols="60">{{ old('respuesta',$contacto->respuesta) }}</textarea><br><br>

        <label>
            <input type="checkbox" name="respondido" value="1" {{ $contacto->respondido ? 'checked' : '' }}>
            Marcar como respondido
        </label><br><br>

        <button type="submit">Guardar cambios</button>
    </form>
</div>