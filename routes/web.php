<?php

use App\Http\Controllers\ProyectoController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('proyectos/total', [ProyectoController::class, 'total'])
    ->name('proyectos.total');
Route::get('proyectos/recientes', [ProyectoController::class, 'recientes'])
    ->name('proyectos.recientes');
Route::get('proyectos/{proyecto}/tareas', [ProyectoController::class, 'tareas'])
    ->whereNumber('proyecto')
    ->name('proyectos.tareas');

Route::resource('proyectos', ProyectoController::class)
    ->only(['index', 'show'])
    ->whereNumber('proyecto');
