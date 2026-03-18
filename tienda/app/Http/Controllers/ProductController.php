<?php

namespace App\Http\Controllers;

use App\Models\Categoria; 
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $categorias = Categoria::all();

        return view('products.index', compact('categorias'));
    }

    public function show()
    {
        $productos = Producto::with('categoria')->get();

        return view('products.show', compact('productos'));
    }

    public function store(Request $request)
{
    Producto::create([
        'Nombre'       => $request->Nombre,
        'Precio'       => $request->Precio,
        'categoria_id' => $request->categoria_id,
    ]);

    return redirect()->route('products.show');
}

}