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
    <h1>✏️ Editar Usuario</h1>

    <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="name">Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ $usuario->name }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="email">Correo</label>
            <input type="email" name="email" class="form-control" value="{{ $usuario->email }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="role">Rol</label>
            <select name="role" class="form-control" required>
                <option value="cliente" {{ $usuario->role == 'cliente' ? 'selected' : '' }}>Cliente</option>
                <option value="productor" {{ $usuario->role == 'productor' ? 'selected' : '' }}>Productor</option>
                <option value="admin" {{ $usuario->role == 'admin' ? 'selected' : '' }}>Administrador</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">💾 Guardar cambios</button>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

    </main>