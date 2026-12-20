<?php

namespace App\Http\Controllers;

use App\Models\CanjePunto;
use App\Models\Cliente;
use App\Models\HistorialCanje;
use Illuminate\Http\Request;
use App\Services\BitacoraService;

class HistorialController extends Controller
{
    public function index(Cliente $cliente)
    {
        $canjes = HistorialCanje::with(['descuento', 'venta'])
            ->where('cliente_id', $cliente->id)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        BitacoraService::consultar('Consultó el historial de canjes del cliente '.$cliente->nombre, 'clientes');

        return view('modules.clientes.canjes', compact('cliente', 'canjes'));
    }

    public function canjear(Request $request, Cliente $cliente)
    {
        $descuento = CanjePunto::findOrFail($request->descuento_id);

        if ($cliente->saldo_puntos < $descuento->puntos) {
            return back()->withErrors(['puntos' => 'El cliente no tiene suficientes puntos.']);
        }

        HistorialCanje::create([
            'cliente_id'   => $cliente->id,
            'canje_punto_id' => $descuento->id,
            'puntos'       => $descuento->puntos,
            'fecha'        => now(),
            'estado'       => 1,
        ]);

        BitacoraService::registrar(
            'canjear',
            'Canjeó '.$descuento->puntos.' puntos del cliente '.$cliente->nombre,
            'clientes'
        );

        return back()->with([
            'descuento_aplicado' => $descuento->descuento,
            'mensaje' => "Se canjearon {$descuento->puntos} puntos por Bs. {$descuento->descuento} de descuento."
        ]);
    }
}
