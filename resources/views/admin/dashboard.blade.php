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

        <!-- Tarjetas de métricas -->
        <section class="admin-stats">
            <div class="card card-blue">
                <h3>Usuarios registrados</h3>
                <p>{{ $usuarios }}</p>
            </div>
            <div class="card card-green">
                <h3>Mensajes recibidos</h3>
                <p>{{ \App\Models\Contacto::count() }}</p>
            </div>
            <div class="card card-yellow">
                <h3>Pendientes</h3>
                <p>{{ \App\Models\Contacto::where('respondido', false)->count() }}</p>
            </div>
        </section>

        <!-- Últimos mensajes -->
        <section class="admin-messages">
            <h2>Últimos mensajes</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Mensaje</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\Contacto::latest()->take(5)->get() as $contacto)
                        <tr>
                            <td>{{ $contacto->nombres }}</td>
                            <td>{{ $contacto->correo }}</td>
                            <td>{{ Str::limit($contacto->mensaje, 40) }}</td>
                            <td>
                                @if($contacto->respondido)
                                    <span class="badge success">Respondido</span>
                                @else
                                    <span class="badge danger">Pendiente</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.contactos.show', $contacto) }}" class="btn-view">Ver</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <a href="{{ route('admin.contactos.index') }}" class="btn-link">Ver todos →</a>
        </section>
    </main>
</div>
</body>
</html>