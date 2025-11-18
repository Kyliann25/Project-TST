<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/barang', [BarangController::class, 'index']);     
Route::get('/barang/{id}', [BarangController::class, 'show']);   
Route::post('/barang', [BarangController::class, 'store']);      
Route::put('/barang/{id}', [BarangController::class, 'update']); 
Route::delete('/barang/{id}', [BarangController::class, 'destroy']); 
Route::get('/barang-cari/{nama}', [BarangController::class, 'cariNama']);
