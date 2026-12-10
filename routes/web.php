<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\ArtikelAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MobilAdminController;
use App\Http\Controllers\Admin\ProfilAdminController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\MobilController;
use Illuminate\Support\Facades\Route;

// Halaman utama website.
Route::get('/', [MobilController::class, 'home'])->name('home');
Route::get('/mobil', [MobilController::class, 'index'])->name('mobil.index');
Route::get('/mobil/{mobil}', [MobilController::class, 'show'])->name('mobil.show');
Route::view('/tentang', 'tentang')->name('tentang');
Route::view('/kontak', 'kontak')->name('kontak');

// Login admin dapat diakses sebelum autentikasi.
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.process');
    });

// Seluruh halaman berikut wajib melewati middleware admin.
Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin')
    ->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('mobils', MobilAdminController::class)->except(['show']);
        Route::resource('artikels', ArtikelAdminController::class)->except(['show']);

        Route::get('/profil', [ProfilAdminController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilAdminController::class, 'update'])->name('profil.update');

        Route::get('/laporan/mobil', [ReportController::class, 'mobil'])->name('reports.mobil');

        Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    });
