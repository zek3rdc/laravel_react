<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SeccionesController;
use App\Http\Controllers\Api\RepresentantesController;

// Apoyo para selects en UI
Route::get('/secciones', [SeccionesController::class, 'index']);
Route::get('/representantes', [RepresentantesController::class, 'index']);
