<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formulario;

class FormularioController extends Controller
{
    public function store(Request $request)
    {
        // Validar datos
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'required|string|max:20',
        ]);

        // Guardar en base de datos
        Formulario::create($validated);

        // Redirigir con mensaje
        return redirect()->back()->with('success', 'Formulario enviado correctamente.');
    }
}

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formulario extends Model
{
    protected $fillable = ['nombre', 'email' , 'telefono'];
    // Aquí puedes agregar más configuraciones del modelo si es necesario
    // Por ejemplo, si necesitas definir una tabla específica:
    // protected $table = 'formularios';
}