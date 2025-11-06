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
    <h1>👥 Gestión de Usuarios</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Fecha Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->id }}</td>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>
                <td>{{ ucfirst($usuario->role) }}</td>
                <td>{{ $usuario->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.usuarios.show', $usuario) }}" class="btn btn-primary btn-sm">Ver</a>
                    <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('admin.usuarios.destroy', $usuario) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
    </main>