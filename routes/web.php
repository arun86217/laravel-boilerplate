<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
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

    // Password reset
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update')->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
});

/*
|--------------------------------------------------------------------------
| Database Management  (no-SSH / no-console deployment tool)
|
| No auth middleware — auth cannot work before migrations have run.
| Every operation is protected by MIGRATION_TOKEN from .env (POST body).
| Set a strong random token; leave it empty to disable all operations.
|
| Typical first-deploy sequence:
|   1. Health Check  — confirm DB is reachable
|   2. Status        — see what needs to run (may fail on first deploy)
|   3. Migrate       — create all tables
|   4. Seed          — create default admin account
|   5. Done — log in at /login
|--------------------------------------------------------------------------
*/
Route::prefix('database')->middleware(['throttle:15,1'])->group(function () {
    Route::get('/', [DatabaseController::class, 'index'])->name('database.index');
    Route::get('/instructions', [DatabaseController::class, 'instructions'])->name('database.instructions');

    // All operations are POST + CSRF + MIGRATION_TOKEN
    Route::post('/health',      [DatabaseController::class, 'health'])->name('database.health');
    Route::post('/status',      [DatabaseController::class, 'status'])->name('database.status');
    Route::post('/migrate',     [DatabaseController::class, 'migrate'])->name('database.migrate');
    Route::post('/fresh',       [DatabaseController::class, 'fresh'])->name('database.fresh');
    Route::post('/fresh-seed',  [DatabaseController::class, 'freshSeed'])->name('database.fresh-seed');
    Route::post('/rollback',    [DatabaseController::class, 'rollback'])->name('database.rollback');
    Route::post('/seed',        [DatabaseController::class, 'seed'])->name('database.seed');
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
