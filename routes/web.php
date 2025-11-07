<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// 🏠 Public pages (no login required)
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/index', [HomeController::class, 'index'])->name('index');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/book', [HomeController::class, 'book'])->name('book');
Route::post('/bookings', [HomeController::class, 'store'])->name('bookings.store');

// 🔒 Protected admin routes (login required)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [HomeController::class, 'admin'])->name('admin');

    // Manage bookings (edit, update, delete)
    Route::get('/edit/{id}', [HomeController::class, 'edit'])->name('edit');
    Route::patch('/update/{id}', [HomeController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [HomeController::class, 'destroy'])->name('delete');
});

// 🚀 Optional: Dashboard route (from Laravel Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// ✨ Laravel Breeze authentication routes (login/register/logout)
require __DIR__.'/auth.php';
