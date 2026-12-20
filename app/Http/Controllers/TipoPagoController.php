<?php

namespace App\Http\Controllers;

use App\Models\TipoPago;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Services\BitacoraService;

class TipoPagoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = TipoPago::query();

        $tipo_pagos = $query->orderBy('estado', 'desc')
                    ->where('estado', 1)
                    ->orderBy('id', 'desc')
                    ->paginate(10)
                    ->withQueryString();

        BitacoraService::consultar('Consultó el listado de tipos de pago', 'tipo_pagos');

        return view('modules.tipo_pagos.index', compact('tipo_pagos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        BitacoraService::consultar('Abrió el formulario para crear tipo de pago', 'tipo_pagos');
        return view('modules.tipo_pagos.create');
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
                Rule::unique('tipo_pagos', 'nombre'),
                'regex:/\S/',
            ],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no debe exceder los 255 caracteres.',
            'nombre.unique' => 'El tipo de pago ya está registrado.',
            'nombre.regex' => 'El nombre no puede estar vacío o solo contener espacios.',
        ]);

        $tipoPago = TipoPago::create($request->only('nombre'));
        BitacoraService::registrar('crear', 'Creó el tipo de pago '.$tipoPago->nombre, 'tipo_pagos');
        return redirect()->route('tipo_pagos.index')->with('success', 'Tipo de pago creado exitosamente');
    }

    public function edit(TipoPago $tipo_pago)
    {
        BitacoraService::consultar('Abrió el formulario para editar el tipo de pago '.$tipo_pago->nombre, 'tipo_pagos');
        return view('modules.tipo_pagos.edit', compact('tipo_pago'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TipoPago $tipo_pago)
    {
        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tipo_pagos', 'nombre')->ignore($tipo_pago->id),
                'regex:/\S/',
            ],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no debe exceder los 255 caracteres.',
            'nombre.unique' => 'El tipo de pago ya está registrado.',
            'nombre.regex' => 'El nombre no puede estar vacío o solo contener espacios.',
        ]);

        $tipo_pago->update($request->only('nombre'));
        BitacoraService::registrar('actualizar', 'Actualizó el tipo de pago '.$tipo_pago->nombre, 'tipo_pagos');
        return redirect()->route('tipo_pagos.index')->with('success', 'Tipo de pago actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function toggle(TipoPago $tipo_pago)
    {
        $tipo_pago->activo = $tipo_pago->activo == 1 ? 0 : 1;
        $tipo_pago->save();
        $mensaje = $tipo_pago->activo == 1 ? 'Tipo de pago activado' : 'Tipo de pago desactivado';

        $estado = $tipo_pago->activo == 1 ? 'activó' : 'desactivó';
        BitacoraService::registrar('activar-desactivar', ucfirst($estado).' el tipo de pago '.$tipo_pago->nombre, 'tipo_pagos');

        return redirect()->route('tipo_pagos.index')->with('success', $mensaje);
    }
    public function destroy(TipoPago $tipo_pago)
    {
        $tipo_pago->update(['estado' => 0]);

        BitacoraService::registrar('eliminar', 'Eliminó el tipo de pago '.$tipo_pago->nombre, 'tipo_pagos');

        return redirect()->route('tipo_pagos.index')->with('success', 'tipo de pago eliminado.');
    }
}
