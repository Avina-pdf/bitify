<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SumaControler extends Controller
{
    public function suma(Request $request)
    {
        $num1 = $request->input('num1');
        $num2 = $request->input('num2');

    }
}