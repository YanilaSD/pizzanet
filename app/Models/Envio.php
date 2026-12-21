<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Envio extends Model
{
    public const SITUACION_PENDIENTE = 'pendiente';

    public const SITUACION_EN_CAMINO = 'en_camino';

    public const SITUACION_ENTREGADO = 'entregado';

    protected $table = 'envios';

    protected $fillable = [
        'venta_id',
        'costo',
        'direccion',
        'referencia',
        'fecha_salida',
        'fecha_entrega',
        'estado',
    ];

    protected $casts = [
        'costo' => 'decimal:2',
        'fecha_salida' => 'datetime',
        'fecha_entrega' => 'datetime',
        'estado' => 'integer',
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function situacion(): string
    {
        if ($this->fecha_entrega) {
            return self::SITUACION_ENTREGADO;
        }

        if ($this->fecha_salida) {
            return self::SITUACION_EN_CAMINO;
        }

        return self::SITUACION_PENDIENTE;
    }

    public function situacionLabel(): string
    {
        return match ($this->situacion()) {
            self::SITUACION_EN_CAMINO => 'En camino',
            self::SITUACION_ENTREGADO => 'Entregado',
            default => 'Pendiente',
        };
    }

    public function situacionColor(): string
    {
        return match ($this->situacion()) {
            self::SITUACION_EN_CAMINO => 'sky',
            self::SITUACION_ENTREGADO => 'green',
            default => 'yellow',
        };
    }
}
