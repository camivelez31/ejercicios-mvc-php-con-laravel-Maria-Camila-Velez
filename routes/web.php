<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return redirect()->route('tareas.index');
});

Route::get('/tareas', [TaskController::class, 'index'])->name('tareas.index');
Route::post('/tareas', [TaskController::class, 'store'])->name('tareas.store');
Route::post('/tareas/{id}/completar', [TaskController::class, 'complete'])->name('tareas.complete');
Route::delete('/tareas/{id}', [TaskController::class, 'destroy'])->name('tareas.destroy');


use App\Http\Controllers\PropinaController;

Route::get('/propinas', [PropinaController::class, 'index'])->name('propinas.index');
Route::post('/propinas/calcular', [PropinaController::class, 'calcular'])->name('propinas.calcular');


use App\Http\Controllers\PasswordController;

Route::get('/contrasenas', [PasswordController::class, 'index'])->name('contrasenas.index');
Route::post('/contrasenas/generar', [PasswordController::class, 'generate'])->name('contrasenas.generate');


use App\Http\Controllers\GastoController;

Route::get('/gastos', [GastoController::class, 'index'])->name('gastos.index');
Route::post('/gastos', [GastoController::class, 'store'])->name('gastos.store');
Route::delete('/gastos/{id}', [GastoController::class, 'destroy'])->name('gastos.destroy');


use App\Http\Controllers\ReservaController;

Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index');
Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
Route::delete('/reservas/{id}', [ReservaController::class, 'destroy'])->name('reservas.destroy');

use App\Http\Controllers\NotaController;

Route::get('/notas', [NotaController::class, 'index'])->name('notas.index');
Route::post('/notas', [NotaController::class, 'store'])->name('notas.store');
Route::get('/notas/buscar', [NotaController::class, 'buscar'])->name('notas.buscar');
Route::delete('/notas/{id}', [NotaController::class, 'destroy'])->name('notas.destroy');

use App\Http\Controllers\EventoController;

Route::get('/eventos', [EventoController::class, 'index'])->name('eventos.index');
Route::post('/eventos', [EventoController::class, 'store'])->name('eventos.store');
Route::get('/eventos/{id}/editar', [EventoController::class, 'edit'])->name('eventos.edit');
Route::post('/eventos/{id}/actualizar', [EventoController::class, 'update'])->name('eventos.update');
Route::delete('/eventos/{id}', [EventoController::class, 'destroy'])->name('eventos.destroy');

use App\Http\Controllers\RecetaController;


Route::get('/recetas', [RecetaController::class, 'index'])->name('recetas.index');
Route::post('/recetas', [RecetaController::class, 'store'])->name('recetas.store');
Route::get('/recetas/buscar', [RecetaController::class, 'buscar'])->name('recetas.buscar');
Route::delete('/recetas/{id}', [RecetaController::class, 'destroy'])->name('recetas.destroy');

use App\Http\Controllers\MemoriaController;
Route::get('/memoria', [MemoriaController::class, 'index'])->name('memoria.index');


use App\Http\Controllers\EncuestaController;

Route::get('/encuestas', [EncuestaController::class, 'index'])->name('encuestas.index');
Route::post('/encuestas', [EncuestaController::class, 'store'])->name('encuestas.store');

Route::get('/encuestas/{id}', [EncuestaController::class, 'ver'])->name('encuestas.ver');
Route::post('/encuestas/{id}/preguntas', [EncuestaController::class, 'agregarPregunta'])->name('encuestas.preguntas.agregar');

Route::get('/encuestas/{id}/responder', [EncuestaController::class, 'responder'])->name('encuestas.responder');
Route::post('/encuestas/{id}/responder', [EncuestaController::class, 'guardarRespuesta'])->name('encuestas.responder.guardar');

Route::get('/encuestas/{id}/resultados', [EncuestaController::class, 'resultados'])->name('encuestas.resultados');

use App\Http\Controllers\CronometroController;
Route::get('/cronometro', [CronometroController::class, 'index'])->name('cronometro.index');
