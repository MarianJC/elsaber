<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\EjemplarController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    // Rutas de admin
    Route::middleware('role:admin')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('usuarios', UsuarioController::class);
        Route::resource('categorias', CategoriaController::class);
        Route::resource('libros', LibroController::class);
        Route::resource('ejemplares', EjemplarController::class)
            ->except(['show'])
            ->parameters([
                'ejemplares' => 'ejemplar'
            ]);

        // Solicitudes
        Route::get('solicitudes', [PrestamoController::class, 'solicitudes'])
            ->name('solicitudes.index');

        Route::post('solicitudes/{solicitud}/confirmar', [PrestamoController::class, 'confirmar'])
            ->name('solicitudes.confirmar');

        // Préstamos
        Route::get('prestamos', [PrestamoController::class, 'index'])
            ->name('prestamos.index');

        Route::post('prestamos/{prestamo}/devolver', [PrestamoController::class, 'devolver'])
            ->name('prestamos.devolver');
    });

    // Rutas de usuario 
    Route::middleware('role:normal|premium')->group(function () {
        Route::get('/catalogo', [UsuarioController::class, 'catalogo'])->name('usuario.catalogo');
        Route::get('/catalogo/{libro}', [UsuarioController::class, 'detalle'])->name('usuario.libro.detalle');
        Route::get('/catalogo-filtrado', [UsuarioController::class, 'catalogoFiltrado'])->name('usuario.catalogoFiltrado');
        Route::get('/mis-prestamos', [UsuarioController::class, 'prestamos'])->name('usuario.prestamos');
        Route::get('/mis-reservas', [UsuarioController::class, 'reservas'])->name('usuario.reservas');
        Route::get('/mi-cuenta', [UsuarioController::class, 'cuenta'])->name('usuario.cuenta');
        Route::post('/cambiar-premium', [UsuarioController::class, 'cambiarPremium'])->name('usuario.premium');
        Route::get('/premium', [UsuarioController::class, 'mostrarPagoPremium'])->name('usuario.pago-premium');

        // Ruta para crear solicitud de libro
        Route::post('/solicitudes/{libro}', [SolicitudController::class, 'store'])->name('solicitudes.store');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
