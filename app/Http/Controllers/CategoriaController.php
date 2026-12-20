<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Services\BitacoraService;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $categorias = Categoria::where('estado', '1')->paginate(10);
        BitacoraService::consultar('Consultó el listado de categorías', 'categorias');
        return view('modules.categorias.index', compact('categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         BitacoraService::consultar('Abrió el formulario para crear categoría', 'categorias');
         return view('modules.categorias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categorias', 'nombre'),
            ],
        ], [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de caracteres.',
            'nombre.max' => 'El nombre no debe exceder los 255 caracteres.',
            'nombre.unique' => 'Ya se registro una categoría con ese nombre antes. Contactese con el administrador de sistema',
        ]);

        $categoria = Categoria::create($request->only('nombre', 'descripcion'));
        BitacoraService::registrar('crear', 'Creó la categoría '.$categoria->nombre, 'categorias');
        return redirect()->route('categorias.index')->with('success', 'Categoria creada exitosamente');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categoria $categoria)
    {
        BitacoraService::consultar('Abrió el formulario para editar la categoría '.$categoria->nombre, 'categorias');
        return view('modules.categorias.edit', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categorias', 'nombre')->ignore($categoria->id),
            ],
        ], [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de caracteres.',
            'nombre.max' => 'El nombre no debe exceder los 255 caracteres.',
            'nombre.unique' => 'Ya existe otra categoría con ese nombre.',
        ]);

        $categoria->update($request->only('nombre', 'descripcion'));
        BitacoraService::registrar('actualizar', 'Actualizó la categoría '.$categoria->nombre, 'categorias');
        return redirect()->route('categorias.index')->with('success', 'Categoria actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->update(['estado' => 0]);
        BitacoraService::registrar('eliminar', 'Eliminó la categoría '.$categoria->nombre, 'categorias');
        return redirect()->route('categorias.index')->with('success', 'Categoria eliminada');
    }
}
