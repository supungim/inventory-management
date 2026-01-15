<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController; //  Add this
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
});

require __DIR__.'/auth.php';

// Item routes
Route::middleware('auth')->group(function () {
    Route::resource('items', ItemController::class);
    Route::post('/items/add', [ItemController::class, 'addStock'])->name('items.add');
    Route::post('/items/deduct', [ItemController::class, 'deductStock'])->name('items.deduct');
});
