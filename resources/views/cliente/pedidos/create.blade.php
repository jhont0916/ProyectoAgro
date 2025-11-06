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
    <link rel="stylesheet" href="{{ asset('assets/dashboard-cliente.css')}}">
</head>

<body>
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

    <div class="container-fluid my-4">
        <div class="row">
            <!-- Sidebar del Cliente -->
            <div class="col-md-3">
                <div class="list-group shadow-sm">
                    <a href="{{ route('cliente.dashboard') }}" class="list-group-item list-group-item-action active">
                        <i class="bi bi-house"></i> Inicio
                    </a>
                    <a href="{{ route('productos') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-basket"></i> Catálogo de Productos
                    </a>
                    <a href="{{ route('cliente.pedidos') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-bag-check"></i> Mis Pedidos
                    </a>
                    <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-person-circle"></i> Mi Perfil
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
            <div class="col-md-9">
                <h3 class="mb-4">Bienvenido {{ Auth::user()->name }}</h3>

                <!-- Resumen de cliente -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card shadow-sm text-center">
                            <div class="card-body">
                                <i class="bi bi-basket fs-1 text-success"></i>
                                <h5 class="mt-2">Productos Disponibles</h5>
                                <h3>{{ $productosCount ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm text-center">
                            <div class="card-body">
                                <i class="bi bi-bag-check fs-1 text-primary"></i>
                                <h5 class="mt-2">Mis Pedidos</h5>
                                <h3>{{ $pedidosCount ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm text-center">
                            <div class="card-body">
                                <i class="bi bi-cash-coin fs-1 text-warning"></i>
                                <h5 class="mt-2">Gastos Totales</h5>
                                <h3>${{ number_format($gastosTotales ?? 0, 0) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Registrar Pedido -->
                <div class="container mt-4">
                    <h3>Registrar Pedido</h3>
                    <hr>

                    <form action="{{ route('cliente.pedidos.store') }}" method="POST">
    @csrf

    <!-- Seleccionar productor -->
    <div class="mb-3">
        <label for="productor_id" class="form-label">Selecciona un Productor</label>
        <select name="productor_id" id="productor_id" class="form-control" required>
            <option value="">-- Selecciona un productor --</option>
            @foreach($productores as $productor)
                <option value="{{ $productor->id }}">{{ $productor->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Contenedor dinámico de productos -->
    <div id="productos-container">
        <div class="row g-2 producto-row mb-2">
            <div class="col-md-6">
                <label class="form-label">Producto</label>
                <select name="productos[]" class="form-control producto-select" required>
                    <option value="">-- Selecciona primero un productor --</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cantidad</label>
                <input type="number" name="cantidades[]" class="form-control" min="1" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger remove-row">X</button>
            </div>
        </div>
    </div>

    <!-- Botón para añadir más filas -->
    <button type="button" id="add-producto" class="btn btn-secondary mb-3">+ Agregar otro producto</button>

    <br>
    <button type="submit" class="btn btn-success">Guardar Pedido</button>
    <a href="{{ route('cliente.pedidos') }}" class="btn btn-secondary">Cancelar</a>
</form>

                </div>
            </div>
        </div>
    </div>

    <!-- Script para cargar productos dinámicamente -->
    <script>
let productorSelect = document.getElementById('productor_id');

// Función para cargar productos en un select
function cargarProductos(productorId, selectElement) {
    selectElement.innerHTML = '<option value="">-- Cargando productos... --</option>';

    if (productorId) {
        fetch(`/productos-por-productor/${productorId}`)
            .then(response => response.json())
            .then(data => {
                selectElement.innerHTML = '<option value="">-- Selecciona un producto --</option>';
                data.forEach(producto => {
                    let option = document.createElement('option');
                    option.value = producto.id;
                    option.textContent = producto.nombre;
                    selectElement.appendChild(option);
                });
            })
            .catch(error => {
                selectElement.innerHTML = '<option value="">Error al cargar productos</option>';
                console.error(error);
            });
    } else {
        selectElement.innerHTML = '<option value="">-- Selecciona primero un productor --</option>';
    }
}

// Cargar productos cuando se cambia el productor
productorSelect.addEventListener('change', function() {
    let productorId = this.value;
    document.querySelectorAll('.producto-select').forEach(select => {
        cargarProductos(productorId, select);
    });
});

// Agregar nueva fila de producto
document.getElementById('add-producto').addEventListener('click', function() {
    let container = document.getElementById('productos-container');
    let row = document.querySelector('.producto-row');
    let newRow = row.cloneNode(true);

    // Limpia valores del clon
    newRow.querySelector('select').innerHTML = '<option value="">-- Selecciona un producto --</option>';
    newRow.querySelector('input').value = '';

    // Evento eliminar fila
    newRow.querySelector('.remove-row').addEventListener('click', function() {
        newRow.remove();
    });

    container.appendChild(newRow);

    // Cargar productos en el nuevo select
    if (productorSelect.value) {
        cargarProductos(productorSelect.value, newRow.querySelector('select'));
    }
});

// Activar eliminar fila en la primera
document.querySelector('.remove-row').addEventListener('click', function() {
    this.closest('.producto-row').remove();
});
</script>

</body>
</html>
