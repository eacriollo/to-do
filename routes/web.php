<?php

use App\Http\Controllers\ProyectoController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('proyectos', [ProyectoController::class, 'index']);
Route::get('proyectos/total', [ProyectoController::class, 'total']);
Route::get('proyectos/recientes', [ProyectoController::class, 'recientes']);

Route::get('proyectos/{proyecto}', [ProyectoController::class, 'show'])
    ->whereNumber('proyecto')
    ->name('proyectos.show');

Route::get('proyectos/{proyecto}/tareas', [ProyectoController::class, 'tareas'])
    ->whereNumber('proyecto')
    ->name('proyectos.tareas');
