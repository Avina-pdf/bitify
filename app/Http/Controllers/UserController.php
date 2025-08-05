<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // Método para mostrar la lista de usuarios
   public function index ()
    {
         // Aquí podrías obtener los usuarios de la base de datos
         // Por ejemplo, usando Eloquent: $usuarios = User::all();
         // Para este ejemplo, simplemente retornaremos una vista
         return view('formulario.user');
    }



}