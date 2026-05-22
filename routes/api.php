<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriaController;
use App\Http\Controllers\ReceptController;

Route::get('/kategoriak', [KategoriaController::class, 'index']);

Route::get('/receptek', [ReceptController::class, 'index']);
Route::get('/receptek/kategoria/{id}', [ReceptController::class, 'szures']);
Route::post('/receptek', [ReceptController::class, 'store']);
Route::delete('/receptek/{id}', [ReceptController::class, 'destroy']);