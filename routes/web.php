<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::redirect('/produk', '/kamar');
Route::get('/produk/{id}', fn (int $id) => redirect()->route('produk.show', $id));
Route::get('/reservasi', [ReservationController::class, 'index'])->name('reservasi.index');
Route::post('/reservasi/{id}', [ReservationController::class, 'store'])->name('reservasi.store');
Route::post('/reservasi/{id}/hapus', [ReservationController::class, 'remove'])->name('reservasi.remove');
Route::get('/kamar', [ProductController::class, 'index'])->name('produk.index');
Route::get('/kamar/{id}', [ProductController::class, 'show'])->name('produk.show');
