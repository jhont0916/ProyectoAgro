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
    <link rel="stylesheet" href="{{ asset('assets/estilodashboard.css')}}">
</head>
<body>
    <!-- Header -->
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
                    <li><a href="{{ route('login') }}">Acceso</a></li>
                    <li><a href="{{ route('register') }}">Registro</a></li>
                </ul>
            </div>
        </header>
    </div>

    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 mb-4">
                <div class="list-group">
                    <a href="{{ route('dashboard') }}" 
                       class="list-group-item list-group-item-action {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                       <i class="bi bi-speedometer2"></i> Mi Dashboard
                    </a>
                    <a href="{{ route('productos.create') }}" 
                       class="list-group-item list-group-item-action {{ request()->routeIs('productos.create') ? 'active' : '' }}">
                       <i class="bi bi-plus-circle"></i> Subir Producto
                    </a>
                    <a href="{{ route('ventasp.index') }}" 
                       class="list-group-item list-group-item-action {{ request()->routeIs('ventasp.index') ? 'active' : '' }}">
                       <i class="bi bi-bag"></i> Ventas
                    </a>
                    <a href="{{ route('productor.configuracion') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-gear"></i> Configuración
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="list-group-item list-group-item-action text-danger">
                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contenido principal -->
            <div class="col-md-9 col-lg-10">
                <h3 class="mb-4">📊 Resumen</h3>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card text-center shadow-sm border-0">
                            <div class="card-body">
                                <h5>Total Ventas</h5>
                                <h3 class="text-success">{{ $ventasp->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center shadow-sm border-0">
                            <div class="card-body">
                                <h5>Última Venta</h5>
                                @if($ventasp->count() > 0)
                                    <h3 class="text-primary">{{ $ventasp->last()->created_at->format('d/m/Y H:i') }}</h3>
                                @else
                                    <h3 class="text-muted">Sin registros</h3>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center shadow-sm border-0">
                            <div class="card-body">
                                <h5>Ingresos</h5>
                                <h3 class="text-warning">
                                    ${{ number_format($ventasp->sum('total'), 0, ',', '.') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gestión de Ventas -->
                <div class="container">
                    <h1 class="mb-4">Gestión de Ventas</h1>

                    <div class="mb-3">
                        <a href="{{ route('ventasp.create') }}" class="btn btn-success">Registrar Nueva Venta</a>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Listado de Ventas</h5>
                            <table class="table table-bordered table-hover mt-3">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Productos</th>
                                        <th>Cantidad</th>
                                        <th>Precio unitario</th>
                                        <th>Total venta</th>
                                        <th>Fecha</th>
                                        <th>Factura</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse($ventasp as $venta)
                                    <tr>
                                        <td>{{ $venta->id }}</td>
                                        <td>
                                            @foreach($venta->detalles as $det)
                                                {{ optional($det->producto)->nombre ?? 'Sin producto' }}<br>
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($venta->detalles as $det)
                                                {{ $det->cantidad }}<br>
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach($venta->detalles as $det)
                                                ${{ number_format($det->precio_unitario, 0, ',', '.') }}<br>
                                            @endforeach
                                        </td>
                                        <td>${{ number_format($venta->total, 0, ',', '.') }}</td>
                                        <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
    @if(!$venta->fecha_factura)
        <!-- Primera vez -->
        <a href="{{ route('ventasp.factura', $venta->id) }}" 
           class="btn btn-sm btn-success" 
           target="_blank">
            <i class="bi bi-file-earmark-plus"></i> Generar Factura
        </a>
    @else
        <!-- Reimpresión -->
        <a href="{{ route('ventasp.factura', $venta->id) }}" 
           class="btn btn-sm btn-primary" 
           target="_blank">
            <i class="bi bi-printer"></i> Reimprimir
        </a>
    @endif
</td>

                                        <td>
                                            <form action="{{ route('ventasp.eliminar', $venta->id) }}" method="POST" onsubmit="return confirm('¿Seguro de eliminar esta venta?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No hay ventas registradas.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> 
            </div> 
        </div> 
    </div>
</body>
</html>
