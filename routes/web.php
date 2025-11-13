<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtikelController;

Route::prefix('indo_techno')->group(function() {
    Route::get('/', [ArtikelController::class, 'index']);
    Route::get('/tambah', [ArtikelController::class, 'create']);
    Route::post('/tambah', [ArtikelController::class, 'store']);

    Route::get('/edit/{id}', [ArtikelController::class, 'edit']);
    Route::post('/edit/{id}', [ArtikelController::class, 'update']);

    Route::get('/hapus/{id}', [ArtikelController::class, 'destroy']);

    Route::get('/artikel/{id}', [ArtikelController::class, 'show']);
});
