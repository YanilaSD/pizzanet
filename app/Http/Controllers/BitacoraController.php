<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\User;
use App\Services\BitacoraService;
use Illuminate\Http\Request;

class BitacoraController extends Controller
{
    public function index(Request $request)
    {
        BitacoraService::consultar('Consultó el listado de bitácora', 'bitacora');

        $bitacoras = Bitacora::query()
            ->with('usuario')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('descripcion', 'like', "%{$search}%")
                        ->orWhere('accion', 'like', "%{$search}%")
                        ->orWhere('modulo', 'like', "%{$search}%")
                        ->orWhere('ip', 'like', "%{$search}%")
                        ->orWhereHas('usuario', function ($usuarioQuery) use ($search) {
                            $usuarioQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('modulo'), fn ($query) => $query->where('modulo', $request->modulo))
            ->when($request->filled('accion'), fn ($query) => $query->where('accion', $request->accion))
            ->when($request->filled('usuario_id'), fn ($query) => $query->where('usuario_id', $request->usuario_id))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $usuarios = User::orderBy('name')->get(['id', 'name']);
        $modulos = Bitacora::query()->select('modulo')->distinct()->orderBy('modulo')->pluck('modulo');
        $acciones = Bitacora::query()->select('accion')->distinct()->orderBy('accion')->pluck('accion');

        return view('modules.bitacora.index', compact('bitacoras', 'usuarios', 'modulos', 'acciones'));
    }
}
