<?php

namespace App\Http\Controllers;

use App\Models\Envio;
use App\Services\BitacoraService;

class EnvioController extends Controller
{
    public function index()
    {
        $envios = Envio::with(['venta.cliente'])
            ->where('estado', 1)
            ->orderByDesc('created_at')
            ->paginate(10);

        BitacoraService::consultar('Consultó el listado de envíos', 'envios');

        return view('modules.envios.index', compact('envios'));
    }

    public function show(Envio $envio)
    {
        abort_if((int) $envio->estado !== 1, 404);

        $envio->load(['venta.cliente', 'venta.tipoPago', 'venta.detalleVentas.producto']);

        BitacoraService::consultar('Consultó el envío #'.$envio->id, 'envios');

        return view('modules.envios.show', compact('envio'));
    }

    public function marcarSalida(Envio $envio)
    {
        abort_if((int) $envio->estado !== 1, 404);

        if ($envio->fecha_salida) {
            return redirect()
                ->route('envios.show', $envio)
                ->with('error', 'Este envío ya tiene registrada la fecha de salida.');
        }

        $envio->update([
            'fecha_salida' => now(),
        ]);

        BitacoraService::registrar(
            'actualizar',
            'Marcó la salida del envío #'.$envio->id.' de la venta #'.$envio->venta_id,
            'envios'
        );

        return redirect()
            ->route('envios.show', $envio)
            ->with('success', 'Salida del envío registrada.');
    }

    public function marcarEntrega(Envio $envio)
    {
        abort_if((int) $envio->estado !== 1, 404);

        if (! $envio->fecha_salida) {
            return redirect()
                ->route('envios.show', $envio)
                ->with('error', 'Primero debes marcar la salida del envío.');
        }

        if ($envio->fecha_entrega) {
            return redirect()
                ->route('envios.show', $envio)
                ->with('error', 'Este envío ya fue marcado como entregado.');
        }

        $envio->update([
            'fecha_entrega' => now(),
        ]);

        BitacoraService::registrar(
            'actualizar',
            'Marcó la entrega del envío #'.$envio->id.' de la venta #'.$envio->venta_id,
            'envios'
        );

        return redirect()
            ->route('envios.show', $envio)
            ->with('success', 'Entrega del envío registrada.');
    }
}
