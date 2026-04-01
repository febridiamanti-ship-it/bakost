<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\kostController; // Pastikan ini yang dipanggil
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Pemilik\DashboardController as PemilikDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;

// ─── Public ───
Route::get('/', [kostController::class, 'home'])->name('home');
Route::get('/api/kost', [kostController::class, 'apiIndex'])->name('api.kost');

// Prefix diubah dari 'kost' menjadi 'kost'
Route::prefix('kost')->name('kost.')->group(function () {
    Route::get('/',             [kostController::class, 'index'])->name('index');
    Route::get('/{kost}',       [kostController::class, 'show'])->name('show');
    
    Route::middleware('auth')->group(function () {
        Route::get('/create',       [kostController::class, 'create'])->name('create');
        Route::post('/',            [kostController::class, 'store'])->name('store');
        Route::get('/{kost}/edit',  [kostController::class, 'edit'])->name('edit');
        Route::put('/{kost}',       [kostController::class, 'update'])->name('update');
        Route::delete('/{kost}',    [kostController::class, 'destroy'])->name('destroy');
    });
});

// ─── Guest Only ───
Route::middleware('guest')->group(function () {
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Auth Required ───
Route::middleware('auth')->group(function () {
    Route::get('/profile',          [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit',     [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',          [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/favorit',          [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorit/{kost}',  [FavoriteController::class, 'toggle'])->name('favorites.toggle');
});

// ─── Pemilik ───
Route::middleware(['auth', 'role:pemilik,admin'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/dashboard',             [PemilikDashboard::class, 'index'])->name('dashboard');
    Route::post('/kost/{kost}/toggle',   [PemilikDashboard::class, 'toggleAvailable'])->name('toggle');
});

// ─── Admin ───
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',             [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/users',                 [AdminDashboard::class, 'users'])->name('users');
    Route::put('/users/{user}/role',     [AdminDashboard::class, 'updateUserRole'])->name('users.role');
    Route::delete('/users/{user}',       [AdminDashboard::class, 'deleteUser'])->name('users.delete');
    Route::get('/kost',                  [AdminDashboard::class, 'kost'])->name('kost');
    Route::delete('/kost/{kost}',        [AdminDashboard::class, 'deletekost'])->name('kost.delete');
});
