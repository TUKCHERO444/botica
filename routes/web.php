<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Public\CarritoController;
use App\Http\Controllers\Public\ComboController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PerfilController;
use App\Http\Controllers\Public\ProductoCatalogoController;
use App\Http\Controllers\Public\RegistroController;
use App\Http\Controllers\Public\SesionController;
use App\Models\Promocion;
use App\Support\InicioPanel;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/combos/{combo}', [ComboController::class, 'show'])->name('public.combos.show');

Route::post('/promociones/{promocion}/click', function (Promocion $promocion) {
    $promocion->increment('clicks');

    return response()->json(['success' => true]);
})->name('public.promociones.click');

Route::get('/productos', [ProductoCatalogoController::class, 'index'])->name('public.productos.index');
Route::get('/productos/buscar', [ProductoCatalogoController::class, 'buscar'])->name('public.productos.buscar');
Route::get('/productos/{producto}', [ProductoCatalogoController::class, 'show'])->name('public.productos.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
});

// El POST queda fuera de "guest" para permitir cambiar de cuenta con una
// sesión activa: AuthController cierra la sesión anterior antes de autenticar.
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login-admin');

Route::middleware('guest:clientes')->group(function () {
    Route::get('/registro', [RegistroController::class, 'showForm'])->name('public.registro');
    Route::post('/registro', [RegistroController::class, 'register']);
    Route::get('/iniciar-sesion', [SesionController::class, 'showForm'])->name('public.login');
    Route::post('/iniciar-sesion', [SesionController::class, 'login'])->middleware('throttle:login-cliente');
});

Route::middleware('auth:clientes')->group(function () {
    Route::post('/cerrar-sesion', [SesionController::class, 'logout'])->name('public.logout');
    Route::get('/mi-perfil', [PerfilController::class, 'show'])->name('public.perfil');
    Route::put('/mi-perfil', [PerfilController::class, 'updateInfo'])->name('public.perfil.update');
    Route::put('/mi-perfil/password', [PerfilController::class, 'updatePassword'])->name('public.perfil.password');

    Route::prefix('carrito')->name('public.carrito.')->group(function () {
        Route::get('/', [CarritoController::class, 'index'])->name('index');
        Route::post('/', [CarritoController::class, 'store'])->name('store');
        Route::put('/{item}', [CarritoController::class, 'update'])->name('update');
        Route::delete('/{item}', [CarritoController::class, 'destroy'])->name('destroy');
        Route::get('/pdf', [CarritoController::class, 'pdf'])->name('pdf');
        Route::get('/whatsapp', [CarritoController::class, 'whatsapp'])->name('whatsapp');
    });

    Route::get('/carrito-count', [CarritoController::class, 'count'])->name('public.carrito.count');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // La ruta vieja /dashboard debe llevar al primer módulo permitido, no
    // siempre al dashboard (los roles sin ese permiso recibían un 403).
    Route::get('/dashboard', function () {
        return redirect()->to(InicioPanel::para(auth()->user()));
    });
});

require __DIR__.'/admin.php';
