<?php

use App\Http\Controllers\MedicosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/medicos', [MedicosController::class, 'index']);
Route::get('/medicos', [MedicosController::class, 'show']);
Route::put('/medicos', [MedicosController::class, 'update']);
Route::delete('/medicos', [MedicosController::class, 'delete']);