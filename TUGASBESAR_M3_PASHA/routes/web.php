<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;


Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/pelanggan/tambah', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])->name('pelanggan.edit');
Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');