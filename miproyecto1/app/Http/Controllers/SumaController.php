<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SumaController extends Controller
{
    public function mostrar()
    {
        return view('suma');
    }
    
    public function sumar(Request $request)
    {
        $request->validate([
            'numero1' => 'required|numeric',
            'numero2' => 'required|numeric',
        ]);
        
        $numero1 = $request->numero1;
        $numero2 = $request->numero2;
        $resultado = $numero1 + $numero2;
        
        return view('suma', compact('numero1', 'numero2', 'resultado'));
    }
}