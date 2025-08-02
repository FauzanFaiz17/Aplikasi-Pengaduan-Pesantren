<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelaporController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');


Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index']);
});

Route::middleware(['auth', 'role:pelapor'])->group(function () {
    Route::get('/dashboard', [PelaporController::class, 'index']);
    Route::get('/pengaduan/buat', [ReportController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [ReportController::class, 'store'])->name('pengaduan.store');
});


Route::get('/', [AuthController::class, 'showLogin'])->name('login');

