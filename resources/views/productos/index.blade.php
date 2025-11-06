<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>

    <!-- Bootstrap y estilos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/estilosproductos.css')}}">
</head>

<body>
    <!-- Start Landing Page -->
    <div class="landing-page">
        <header class="header">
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

    <!-- Carrusel -->
    <div class="container-fluid p-0">
        <div id="carouselAgro" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('assets/carrusel1.jpg') }}" class="d-block w-100 banner-carousel" alt="Banner 1">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/carrusel5.jpg') }}" class="d-block w-100 banner-carousel" alt="Banner 2">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/carrusel4.jpg') }}" class="d-block w-100 banner-carousel" alt="Banner 3">
                </div>
            </div>
            <!-- Controles -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselAgro" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselAgro" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    </div>

    <!-- Sección categorías -->
    <div class="container-fluid py-5 px-4 bg-light">
        <h4 class="mb-4 fw-bold">Explorar categorías</h4>
        <div class="row g-3">
            @foreach($categorias as $categoria)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <a href="{{ route('productos', ['categoria' => $categoria->id]) }}" class="text-decoration-none">
                        <div class="categoria-card" 
                             style="background-image: url('{{ asset('assets/' . strtolower($categoria->nombre) . '.jpg') }}');">
                            <span>{{ $categoria->nombre }}</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Catálogo de productos -->
    <div class="container mt-5">
        <h2 class="text-center mb-4">Catálogo de Productos</h2>
        <div class="row">
            @forelse($productos as $producto)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        {{-- Imagen del producto --}}
                        @if($producto->imagen)
                            <img src="{{ asset('storage/'.$producto->imagen) }}" class="card-img-top" alt="{{ $producto->nombre }}">
                        @else
                            <img src="https://via.placeholder.com/200" class="card-img-top" alt="Producto">
                        @endif

                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $producto->nombre }}</h5>
                            <p class="card-text">{{ $producto->descripcion }}</p>
                            <p><strong>${{ number_format($producto->precio, 0, ',', '.') }}</strong></p>

                            {{-- Mostrar productor --}}
                            <p class="text-muted">
                                <i class="bi bi-person-circle"></i> 
                                {{ $producto->user->name ?? 'Productor no asignado' }}
                            </p>

                            <!-- Botones -->
                            <div class="acciones d-grid gap-2">
                                <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-primary">
                                    <i class="bi bi-eye"></i> Ver Producto
                                </a>

                                @if($producto->user && $producto->user->telefono)
                                    <a href="https://wa.me/{{ $producto->user->telefono }}?text=Hola%20estoy%20interesado%20en%20tu%20producto%20{{ urlencode($producto->nombre) }}"
                                       target="_blank"
                                       class="btn btn-success">
                                       <i class="bi bi-whatsapp"></i> Contactar por WhatsApp
                                    </a>
                                @else
                                    <button class="btn btn-secondary" disabled>
                                        Productor sin WhatsApp
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">No hay productos disponibles.</p>
            @endforelse
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
