<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoriasController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/empleado', [EmpleadoController::class, 'index'])
    ->middleware('auth')
    ->name('empleado.index');
Route::get('/empleado/create', [EmpleadoController::class, 'create'])->name('empleado.create');
Route::post('/empleado', [EmpleadoController::class, 'store'])->name('empleado.store');
Route::get('/empleado/{empleado}/edit', [EmpleadoController::class, 'edit'])->middleware('auth')->name('empleado.edit');
Route::put('/empleado/{empleado}', [EmpleadoController::class, 'update'])->middleware('auth')->name('empleado.update');
Route::delete('/empleado/{empleado}', [EmpleadoController::class, 'destroy'])->middleware('auth')->name('empleado.destroy');

Auth::routes([
    'register' => false, 'reset' => false]);

Route::get('/home', [EmpleadoController::class, 'index'])->name('home');

//cuando el usuario se loguee busca el controlador y busca la clase index para ejecutarla
Route::group(['middleware' => ['auth']], function () {
    Route::get('/', [EmpleadoController::class, 'index'])->name('home');
});

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/admin', [AdminController::class, 'index'])
    ->name('admin.index')
    ->middleware('auth.admin');

Route::resource('producto', ProductoController::class);

Route::resource('categorias', CategoriasController::class);