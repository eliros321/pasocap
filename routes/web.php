<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\GestionProyectoController;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//Route::resource('proyectos',ProyectoController::class);

///-------------PROYECTOS----------------///////////////////
Route::get('proyectos',        [ProyectoController::class,'index'])->name('proyectos.index');
Route::get('proyectos/list',   [ProyectoController::class,'list'])->name('proyectos.list');
Route::post('proyectos',       [ProyectoController::class,'store'])->name('proyectos.store');
Route::put('proyectos/{proyecto}',    [ProyectoController::class,'update'])->name('proyectos.update');
Route::delete('proyectos/{proyecto}', [ProyectoController::class,'destroy'])->name('proyectos.destroy');

///-------------GESTION DE PROYECTOS----------------///////////////////
Route::get('gestion-proyectos',                 [GestionProyectoController::class, 'index'])->name('gestion.index');
Route::get('gestion-proyectos/list',            [GestionProyectoController::class, 'list'])->name('gestion.list');
Route::post('gestion-proyectos',                [GestionProyectoController::class, 'store'])->name('gestion.store');
Route::put('gestion-proyectos/{gestion}',       [GestionProyectoController::class, 'update'])->name('gestion.update');
Route::delete('gestion-proyectos/{gestion}',    [GestionProyectoController::class, 'destroy'])->name('gestion.destroy');