<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->dashboardRoute());
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:tendik'])->group(function () {
    Route::get('/tendik/dashboard', fn () => view('dashboard.index', [
        'title' => 'Dashboard Tendik',
    ]))->name('tendik.dashboard');
});

Route::middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/dosen/dashboard', fn () => view('dashboard.index', [
        'title' => 'Dashboard Dosen',
    ]))->name('dosen.dashboard');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/mahasiswa/dashboard', fn () => view('dashboard.index', [
        'title' => 'Dashboard Mahasiswa',
    ]))->name('mahasiswa.dashboard');
});
