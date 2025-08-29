<?php

use App\Http\Controllers\Admin\MenuCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/products/update/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/delete/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/menu-categories', [MenuCategoryController::class, 'index'])->name('menuCategories.index');
    Route::get('/menu-categories/create', [MenuCategoryController::class, 'create'])->name('menuCategories.create');
    Route::post('/menu-categories', [MenuCategoryController::class, 'store'])->name('menuCategories.store');
    Route::get('/menu-categories/{id}/edit', [MenuCategoryController::class, 'edit'])->name('menuCategories.edit');
    Route::post('/menu-categories/update/{id}', [MenuCategoryController::class, 'update'])->name('menuCategories.update');
    Route::delete('/menu-categories/delete/{id}', [MenuCategoryController::class, 'destroy'])->name('menuCategories.destroy');
});

require __DIR__ . '/auth.php';
