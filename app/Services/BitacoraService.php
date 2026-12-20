<?php

namespace App\Services;

use App\Models\Bitacora;
use Illuminate\Support\Facades\Log;
use Throwable;

class BitacoraService
{
    public static function registrar(
        string $accion,
        string $descripcion,
        string $modulo,
        ?int $usuarioId = null
    ): void {
        self::guardar($accion, $descripcion, $modulo, false, $usuarioId);
    }

    public static function consultar(
        string $descripcion,
        string $modulo,
        string $accion = 'consultar'
    ): void {
        self::guardar($accion, $descripcion, $modulo, true);
    }

    private static function guardar(
        string $accion,
        string $descripcion,
        string $modulo,
        bool $esLectura,
        ?int $usuarioId = null
    ): void {
        if (! config('bitacora.habilitada')) {
            return;
        }

        if ($esLectura && ! config('bitacora.registrar_lecturas')) {
            return;
        }

        if (! $esLectura && ! config('bitacora.registrar_modificaciones')) {
            return;
        }

        $usuarioId ??= auth()->id();

        if (! $usuarioId) {
            return;
        }

        try {
            Bitacora::create([
                'usuario_id' => $usuarioId,
                'accion' => $accion,
                'ip' => request()->ip() ?? '0.0.0.0',
                'descripcion' => $descripcion,
                'modulo' => $modulo,
            ]);
        } catch (Throwable $e) {
            Log::error('No se pudo registrar la bitácora: '.$e->getMessage());
        }
    }
}
