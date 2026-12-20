<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Rol;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Services\BitacoraService;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $usuarios = User::query()
            ->when($search, fn($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('id', 'desc')
            ->paginate(10);

        BitacoraService::consultar('Consultó el listado de usuarios', 'usuarios');

        return view('modules.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Rol::where('estado', 1)->get();
        BitacoraService::consultar('Abrió el formulario para crear usuario', 'usuarios');
        return view('modules.usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'roles' => 'nullable|array',
            'roles.*' => 'integer|exists:roles,id',
        ], [
            'nombre.required' => 'El campo Nombre es obligatorio.',
            'nombre.string' => 'El Nombre debe ser un texto válido.',
            'nombre.max' => 'El Nombre no debe exceder los 255 caracteres.',

            'email.required' => 'El campo Correo es obligatorio.',
            'email.email' => 'El Correo debe tener un formato válido.',
            'email.max' => 'El Correo no debe exceder los 255 caracteres.',
            'email.unique' => 'El Correo ya está registrado, elige otro.',

            'roles.array' => 'Los roles seleccionados no son válidos.',
            'roles.*.exists' => 'Uno de los roles seleccionados no existe.',
        ]);

        // Password temporal (puedes cambiar la lógica)
        // $password = str()->random(10);

        $usuario = User::create([
            'name' => Str::upper($request->nombre),
            'email' => Str::lower($request->email),
            'password' => Hash::make(12345678),
            'estado' => 1,
        ]);

        if ($request->filled('roles')) {
            $usuario->roles()->sync($request->roles);
        }

        BitacoraService::registrar('crear', 'Creó el usuario '.$usuario->name, 'usuarios');

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function edit(string $id)
    {
        $usuario = User::findOrFail($id);
        $roles = Rol::where('estado', 1)->get();
        $rolesAsignados = $usuario->roles()->pluck('roles.id')->toArray();

        BitacoraService::consultar('Abrió el formulario para editar el usuario '.$usuario->name, 'usuarios');

        return view('modules.usuarios.edit', compact('usuario', 'roles', 'rolesAsignados'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $usuario->id,
            'roles' => 'nullable|array',
            'roles.*' => 'integer|exists:roles,id',
        ], [
            'nombre.required' => 'El campo Nombre es obligatorio.',
            'nombre.string' => 'El Nombre debe ser un texto válido.',
            'nombre.max' => 'El Nombre no debe exceder los 255 caracteres.',

            'email.required' => 'El campo Correo es obligatorio.',
            'email.email' => 'El Correo debe tener un formato válido.',
            'email.max' => 'El Correo no debe exceder los 255 caracteres.',
            'email.unique' => 'El Correo ya está registrado, elige otro.',

            'roles.array' => 'Los roles seleccionados no son válidos.',
            'roles.*.exists' => 'Uno de los roles seleccionados no existe.',
        ]);

        $usuario->update([
            'name' => Str::upper($request->nombre),
            'email' => Str::lower($request->email),
        ]);

        $usuario->roles()->sync($request->roles ?? []);

        BitacoraService::registrar('actualizar', 'Actualizó el usuario '.$usuario->name, 'usuarios');

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function toggle(string $id)
    {
        $usuario = User::findOrFail($id);
        $usuario->estado = $usuario->estado == '1' ? '0' : '1';
        $usuario->update();

        $estado = $usuario->estado == '1' ? 'activó' : 'desactivó';
        BitacoraService::registrar('activar-desactivar', ucfirst($estado).' el usuario '.$usuario->name, 'usuarios');

        return redirect()->route('usuarios.index')->with('success', 'Estado actualizado correctamente.');
    }

    public function reset_pwd(string $id)
    {
        $usuario = User::findOrFail($id);
        $usuario->password = Hash::make(12345678);
        $usuario->update();

        BitacoraService::registrar('resetear-contrasena', 'Reseteó la contraseña del usuario '.$usuario->name, 'usuarios');

        return redirect()->route('usuarios.index')->with('success', 'Password reseteado correctamente. Su nueva contraseña es: 12345678.');
    }

    public function reset_f2a(string $id)
    {
        $usuario = User::findOrFail($id);
        $usuario->two_factor_secret = null;
        $usuario->two_factor_recovery_codes = null;
        $usuario->two_factor_confirmed_at = null;
        $usuario->update();

        BitacoraService::registrar('resetear-2fa', 'Reseteó el doble factor del usuario '.$usuario->name, 'usuarios');

        return redirect()->route('usuarios.index')->with('success', 'Doble factor resetado.');
    }
}
