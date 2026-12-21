<?php

namespace App\Http\Controllers;

use App\Models\Trabajador;
use App\Services\BitacoraService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TrabajadorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trabajadores = Trabajador::where('estado', 1)->paginate(10);
        BitacoraService::consultar('Consultó el listado de trabajadores', 'trabajadores');

        return view('modules.trabajadores.index', compact('trabajadores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        BitacoraService::consultar('Abrió el formulario para crear trabajador', 'trabajadores');

        return view('modules.trabajadores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages());

        $trabajador = Trabajador::create([
            'nombre' => Str::upper($request->nombre),
            'fecha_ingreso' => $request->fecha_ingreso,
            'ci' => $request->ci,
            'celular' => $request->celular,
            'cargo' => Str::upper($request->cargo),
            'estado' => 1,
        ]);

        BitacoraService::registrar('crear', 'Creó el trabajador '.$trabajador->nombre, 'trabajadores');

        return redirect()->route('trabajadores.index')->with('success', 'Trabajador creado exitosamente');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trabajador $trabajador)
    {
        BitacoraService::consultar('Abrió el formulario para editar el trabajador '.$trabajador->nombre, 'trabajadores');

        return view('modules.trabajadores.edit', compact('trabajador'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trabajador $trabajador)
    {
        $request->validate($this->rules($trabajador->id), $this->messages());

        $trabajador->update([
            'nombre' => Str::upper($request->nombre),
            'fecha_ingreso' => $request->fecha_ingreso,
            'ci' => $request->ci,
            'celular' => $request->celular,
            'cargo' => Str::upper($request->cargo),
        ]);

        BitacoraService::registrar('actualizar', 'Actualizó el trabajador '.$trabajador->nombre, 'trabajadores');

        return redirect()->route('trabajadores.index')->with('success', 'Trabajador actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trabajador $trabajador)
    {
        $trabajador->update(['estado' => 0]);
        BitacoraService::registrar('eliminar', 'Eliminó el trabajador '.$trabajador->nombre, 'trabajadores');

        return redirect()->route('trabajadores.index')->with('success', 'Trabajador eliminado');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?int $trabajadorId = null): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[\pL\s]+$/u',
            ],
            'ci' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9A-Za-z\s\-]+$/',
                Rule::unique('trabajadores', 'ci')->ignore($trabajadorId),
            ],
            'celular' => [
                'required',
                'string',
                'min:7',
                'max:20',
                'regex:/^[0-9]+$/',
                Rule::unique('trabajadores', 'celular')->ignore($trabajadorId),
            ],
            'cargo' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[\pL\s]+$/u',
            ],
            'fecha_ingreso' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de caracteres.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no debe exceder los 255 caracteres.',
            'nombre.regex' => 'El nombre solo puede contener letras y espacios.',

            'ci.required' => 'El CI es obligatorio.',
            'ci.string' => 'El CI debe ser una cadena de texto.',
            'ci.max' => 'El CI no debe tener más de 20 caracteres.',
            'ci.regex' => 'El CI solo puede contener letras, números, espacios y guiones.',
            'ci.unique' => 'Este CI ya está registrado.',

            'celular.required' => 'El celular es obligatorio.',
            'celular.string' => 'El celular debe ser una cadena de texto.',
            'celular.min' => 'El celular debe tener al menos 7 dígitos.',
            'celular.max' => 'El celular no debe tener más de 20 caracteres.',
            'celular.regex' => 'El celular solo puede contener números.',
            'celular.unique' => 'Este celular ya está registrado.',

            'cargo.required' => 'El cargo es obligatorio.',
            'cargo.string' => 'El cargo debe ser una cadena de caracteres.',
            'cargo.min' => 'El cargo debe tener al menos 2 caracteres.',
            'cargo.max' => 'El cargo no debe exceder los 100 caracteres.',
            'cargo.regex' => 'El cargo solo puede contener letras y espacios.',

            'fecha_ingreso.required' => 'La fecha de ingreso es obligatoria.',
            'fecha_ingreso.date' => 'La fecha de ingreso debe ser una fecha válida.',
            'fecha_ingreso.before_or_equal' => 'La fecha de ingreso no puede ser posterior a hoy.',
        ];
    }
}
