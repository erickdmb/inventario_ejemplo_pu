<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarioController;

Route::permanentRedirect('/', '/dashboard')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::post('/inventario', [InventarioController::class, 'store'])->name('inventario.store');
    Route::post('/venta', [InventarioController::class, 'vender'])->name('inventario.vender');
    Route::post('/ingreso', [InventarioController::class, 'ingreso'])->name('inventario.ingreso');
    Route::post('/categorias', [InventarioController::class, 'crearCategoria'])->name('inventario.categorias.store');
    Route::patch('/inventario/{id}', [InventarioController::class, 'actualizar'])->name('inventario.actualizar');
    Route::post('/inventario/{id}/toggle-activo', [InventarioController::class, 'toggleActivo'])->name('inventario.toggle-activo');
    Route::delete('/categorias/{id}', [InventarioController::class, 'eliminarCategoria'])->name('inventario.categorias.destroy');
    Route::get('/categoria-productos', [InventarioController::class, 'categoriaProductos'])->name('inventario.categoria-productos');
    Route::get('/ventas', [InventarioController::class, 'ventas'])->name('inventario.ventas');
});
