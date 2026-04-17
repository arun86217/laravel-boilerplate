<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DatabaseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('home'))->name('home');
Route::get('/privacy', fn () => view('pages.privacy-policy'))->name('privacy');
Route::get('/terms', fn () => view('pages.terms-of-service'))->name('terms');
Route::get('/cookies', fn () => view('pages.cookie-policy'))->name('cookies');
Route::get('/legal', fn () => view('pages.legal'))->name('legal');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,5');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Database Management
|
| Requires authentication. Destructive operations (POST) additionally
| require the MIGRATION_TOKEN value from .env in the request body.
|--------------------------------------------------------------------------
*/
Route::prefix('database')->middleware(['auth', 'throttle:20,1'])->group(function () {
    Route::get('/', [DatabaseController::class, 'index'])->name('database.index');
    Route::get('/instructions', [DatabaseController::class, 'instructions'])->name('database.instructions');

    // Read-only – no token needed beyond auth
    Route::get('/status', [DatabaseController::class, 'status'])->name('database.status');
    Route::get('/health', [DatabaseController::class, 'health'])->name('database.health');

    // Destructive – POST (CSRF-protected) + MIGRATION_TOKEN in body
    Route::post('/migrate', [DatabaseController::class, 'migrate'])->name('database.migrate');
    Route::post('/rollback', [DatabaseController::class, 'rollback'])->name('database.rollback');
    Route::post('/refresh', [DatabaseController::class, 'refresh'])->name('database.refresh');
    Route::post('/seed', [DatabaseController::class, 'seed'])->name('database.seed');
});

/*
|--------------------------------------------------------------------------
| Add Your Business Logic Routes Here
|--------------------------------------------------------------------------
|
| Route::middleware('auth')->group(function () {
|     Route::resource('posts', PostController::class);
| });
|
*/
