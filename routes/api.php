<?php

use App\Http\Controllers\Api\MatriculadoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/historia_academica/documentos', [MatriculadoController::class, 'documentosDisponibles']);
Route::get('/historia_academica/documento/{documento}', [MatriculadoController::class, 'historiaAcademicaPorDocumento']);
Route::get('/historia_academica/{periodo}', [MatriculadoController::class, 'historiaAcademica']);
Route::post('/matriculados/import', [MatriculadoController::class, 'import']);
