<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\DashboardController;


Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn () => Inertia::render('Dashboard'))->name('dashboard');
    Route::get('/products', fn () => Inertia::render('Products'))->name('products');
    Route::get('/test_videos', fn () => Inertia::render('Test_videos'))->name('test_videos');

    Route::get('/products/data', [ProductController::class, 'fetch'])->name('products.fetch');
    Route::get('/dashboard/data', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});

require __DIR__ . '/auth.php';
