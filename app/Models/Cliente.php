<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'ci',
        'celular',
        'correo',
        'estado',
    ];

    protected $table = 'clientes';

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function historialCanjes()
    {
        return $this->hasMany(HistorialCanje::class);
    }

    public function getSaldoPuntosAttribute(): int
    {
        $ganados  = $this->ventas()->where('estado', 1)->sum('puntos');
        $canjeados = $this->historialCanjes()->sum('puntos');
        return $ganados - $canjeados;
    }

    public static function calcularPuntos(float $total): int
    {
        return (int) floor($total / 10);
    }

    public function esAnonimo(): bool
    {
        return $this->ci === config('app.ci_anonimo');
    }

    public function puedeRecibirEnvio(): bool
    {
        if ($this->esAnonimo()) {
            return false;
        }

        $nombre = trim((string) $this->nombre);
        $celular = trim((string) $this->celular);

        if ($nombre === '' || mb_strtolower($nombre) === 'sin nombre') {
            return false;
        }

        if ($celular === '' || $celular === (string) config('app.ci_anonimo')) {
            return false;
        }

        return true;
    }

    public static function validateClienteAnonimo($cliente): bool
    {
        return $cliente instanceof self && $cliente->esAnonimo();
    }
}
