<?php

namespace App\Http\Controllers;

use App\Models\CategoriaPuesto;
use Illuminate\Http\Request;

class CategoriaPuestoController extends Controller
{
    // Listar categorías
    public function index()
    {
        $categorias = CategoriaPuesto::all();
        return view('categorias_puestos.index', compact('categorias'));
    }

    // Mostrar formulario
    public function create()
    {
        return view('categorias_puestos.create');
    }

    // Guardar categoría
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'precio_base' => 'required|numeric|min:0'
        ]);

        CategoriaPuesto::create($request->all());

        return redirect()->route('categorias_puestos.index')
                         ->with('success', 'Categoría registrada correctamente');
    }

    // Editar categoría
    public function edit($id)
    {
        $categoria = CategoriaPuesto::findOrFail($id);
        return view('categorias_puestos.edit', compact('categoria'));
    }

    // Actualizar categoría
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'precio_base' => 'required|numeric|min:0'
        ]);

        $categoria = CategoriaPuesto::findOrFail($id);
        $categoria->update($request->all());

        return redirect()->route('categorias_puestos.index')
                         ->with('success', 'Categoría actualizada correctamente');
    }
}
