<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;

// Controladores de productor
use App\Http\Controllers\ClienteDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VentaspController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\Productor\ProductorController;
use App\Http\Controllers\ClientePedidoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ContactoController;

use App\Http\Controllers\TestimonioController;

// Controladores de auth/admin
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Admin\ContactoAdminController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\UsuarioAdminController;
use App\Http\Controllers\Admin\ConfigController as AdminConfigController;

// ---------------- Página principal ----------------
Route::get('/', function () {
    return view('welcome');
})->name('casa');

// Guardar testimonio (formulario público)
Route::post('/testimonios', [TestimonioController::class, 'store'])->name('testimonios.store');
Route::get('/admin/testimonios', [TestimonioController::class, 'index'])->name('admin.testimonios.index');


Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Dashboard admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');


     

// Dashboard admin configuración
    Route::get('configuracion', [\App\Http\Controllers\Admin\ConfigController::class, 'edit'])->name('admin.configuracion.edit');
    Route::put('configuracion', [\App\Http\Controllers\Admin\ConfigController::class, 'update'])->name('admin.configuracion.update');

    // Contactos admin
    Route::get('/contactos', [ContactoAdminController::class, 'index'])->name('admin.contactos.index');
    Route::get('/contactos/{contacto}', [ContactoAdminController::class, 'show'])->name('admin.contactos.show');
    Route::put('/contactos/{contacto}', [ContactoAdminController::class, 'update'])->name('admin.contactos.update');
    Route::delete('/contactos/{contacto}', [ContactoAdminController::class, 'destroy'])->name('admin.contactos.destroy');

    // Usuarios admin
    Route::resource('usuarios', UsuarioAdminController::class)->names('admin.usuarios');
});

Route::get('/cliente/pedidos/{id}/factura', [App\Http\Controllers\ClientePedidoController::class, 'factura'])
    ->name('cliente.pedidos.factura');

//--- Rutas para el productor ---
// routes/web.php

Route::get('/productos-por-productor/{id}', function ($id) {
    $productos = \App\Models\Producto::where('user_id', $id)->get();
    return response()->json($productos);
})->name('productos.por.productor');



// ---- Dashboard del productor: listado de ventas ----
Route::get('/dashboard/ventas', [ProductorVentaController::class, 'index'])
    ->middleware('auth')
    ->name('productor.ventas.index');

      // Generar factura en PDF
    Route::get('/ventasp/factura/{id}', [VentasPController::class, 'factura'])->name('ventasp.factura');


    Route::delete('/ventasp/{id}/eliminar', [VentaspController::class, 'eliminar'])->name('ventasp.eliminar');


// Manejo de formulario de contacto
    Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');

// Rutas de productos (públicas)
// Listar productos (público)
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');

// Ver detalle de un producto
Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('productos.show');


Route::get('/productos', [ProductoController::class, 'index'])->name('productos');


// Páginas estáticas
Route::view('/contacto', 'contacto')->name('contacto');
Route::view('/testimonios', 'testimonios')->name('testimonios');
Route::view('/sobrenosotros', 'sobrenosotros')->name('sobrenosotros');

Route::get('/ventasp', [VentaspController::class, 'index'])->name('ventasp.index');
Route::get('/ventasp/create', [VentaspController::class, 'create'])->name('ventasp.create');
Route::post('/ventasp', [VentaspController::class, 'store'])->name('ventasp.store');



// Rutas protegidas (requieren login)
Route::middleware('auth')->group(function () {

    

    // Dashboard productor
Route::get('/dashboard', [DashboardController::class, 'index'])
->middleware(['auth', 'role:productor'])     
->name('dashboard');

// Dashboard cliente
Route::get('/cliente/dashboard', [ClienteDashboardController::class, 'index'])
->middleware(['auth', 'role:cliente'])
    ->name('cliente.dashboard');





    
    // Perfil del cliente
    Route::put('/cliente/update',   [ClienteController::class, 'update'])->name('cliente.update');
    Route::delete('/cliente/destroy',[ClienteController::class, 'destroy'])->name('cliente.destroy');
 
      Route::get('/productor/configuracion', [ProductorController::class, 'edit'])->name('productor.configuracion');
    Route::put('/productor/configuracion', [ProductorController::class, 'update'])->name('productor.update');
    Route::delete('/productor/eliminar', [ProductorController::class, 'destroy'])->name('productor.destroy');

    // Pedidos cliente
    Route::get('/cliente/pedidos', [ClientePedidoController::class, 'index'])->name('cliente.pedidos');
    Route::get('/cliente/pedidos/crear', [ClientePedidoController::class, 'create'])->name('cliente.pedidos.create');
    Route::post('/cliente/pedidos', [ClientePedidoController::class, 'store'])->name('cliente.pedidos.store');
    Route::get('/cliente/pedidos/{pedido}/editar', [ClientePedidoController::class, 'edit'])->name('cliente.pedidos.edit');
    Route::put('/cliente/pedidos/{pedido}', [ClientePedidoController::class, 'update'])->name('cliente.pedidos.update');
    Route::delete('/cliente/pedidos/{pedido}', [ClientePedidoController::class, 'destroy'])->name('cliente.pedidos.destroy');

    // Ventas
    Route::get('/ventas', [ProductorVentaController::class, 'index'])->name('ventas');

    // Perfil general
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');




    // CRUD productos
    Route::get('/dashboard/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/dashboard/productos/create', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/dashboard/productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/dashboard/productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('/dashboard/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/dashboard/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');
});

require __DIR__.'/auth.php';
