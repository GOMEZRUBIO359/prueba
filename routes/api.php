<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Api\ComplementosController;



Route::controller(PacienteController::class)->group(function () {
    Route::get('/pacientes', 'index');
    Route::post('/pacientes', 'store');
    Route::get('/pacientes/{paciente}', 'show');
    Route::put('/pacientes/{paciente}', 'update');
    Route::delete('/pacientes/{paciente}', 'destroy');
});


Route::controller(ComplementosController::class)->group(function () {
    Route::get('/departamentos', 'departamentos');
    Route::get('/municipios/{departamentoId}', 'municipios');
    Route::get('/generos', 'generos');
    Route::get('/tipos-documento', 'tiposDocumento');
});
