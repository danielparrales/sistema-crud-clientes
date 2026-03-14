<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria; // No olvides importar el modelo

class CategoriaController extends Controller
{
    /**
     * Muestra la tabla con todas las categorías.
     */
    public function index()
    {
        $categorias = Categoria::all();
        return view('categorias.index', compact('categorias'));
    }

    /**
     * Muestra el formulario para crear una categoría.
     */
    public function create()
    {
        
        return view('categorias.create');
    }

    /**
     * Guarda la categoría en la base de datos y REDIRIGE.
     */
    public function store(Request $request)
    {
        // Validar que el nombre no esté vacío
        $request->validate([
            'nombre' => 'required|max:255',
        ]);

        // Crear la categoría
        Categoria::create($request->all());

        // Redirigir a la tabla con mensaje de éxito
        return redirect()->route('categorias.index')->with('success', 'Categoría creada exitosamente.');
    }

    /**
     * Los métodos edit, update y destroy seguirían la misma lógica que Clientes...
     */
}