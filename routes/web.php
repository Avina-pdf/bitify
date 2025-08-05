<?php

use Illuminate\Support\Facades\Route;
use  Illuminate\Http\Request;
use App\Http\Controllers\FormularioController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('index');
});

Route::get('/Calculadora', function () {
    return view('Calculadora');
});
Route::get('/index', function () {
    return view('index');
});

Route::get('/formulario', function () {
    return view('formulario');
});


Route::post('/formulario/enviar', [FormularioController::class, 'store'])->name('formulario.enviar');

 
Route::get('/formulario/user', [UserController::class, 'index'])->name('usuarios.index');





