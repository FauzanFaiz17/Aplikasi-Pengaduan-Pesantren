<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelaporController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;



Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');;


Route::middleware(['auth', 'role:admin, superadmin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index']);
    // Perlu diperbaiki agar berjalan
    // Route::get('/pengaduan/buat', [ReportController::class, 'create'])->name('pengaduan.create');   
    Route::get('/admin/proses', function () { return view('admin.daftar_laporan'); });
    Route::get('/admin/proses/id', function () { return view('admin.proses'); });
    // Ditambahkan hanya untuk testing
    Route::get('/admin/kelola', function () { return view('admin.kelola'); });
});

Route::middleware(['auth', 'role: superadmin'])->group(function () {
    // Route::get('/admin/kelola', function () { return view('admin.kelola'); });
});

Route::middleware(['auth', 'role:pelapor'])->group(function () {
    Route::get('/dashboard', [PelaporController::class, 'index']);
    Route::get('/pengaduan/buat', [ReportController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [ReportController::class, 'store'])->name('pengaduan.store');
});


Route::get('/', function () { return view('landing'); });
Route::get('/edukasi', function () { return view('edukasi'); });
