<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    public const TIPO_MESA = 'mesa';

    public const TIPO_LLEVAR = 'llevar';

    public const TIPO_ENVIO = 'envio';

    public const TIPOS_VENTA = [
        self::TIPO_MESA => 'Para la mesa',
        self::TIPO_LLEVAR => 'Para recoger o llevar',
        self::TIPO_ENVIO => 'Envío',
    ];

    protected $fillable = [
        'usuario_id',
        'promocion_id',
        'tipo_pago_id',
        'tipo_venta',
        'cliente_id',
        'puntos',
        'subtotal',
        'descuento',
        'total',
        'estado',
    ];

    protected $table = 'ventas';

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function tipoPago()
    {
        return $this->belongsTo(TipoPago::class, 'tipo_pago_id');
    }

    public function promocion()
    {
        return $this->belongsTo(Promocion::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function envio()
    {
        return $this->hasOne(Envio::class);
    }

    public function consumo(): float
    {
        return round(max((float) $this->subtotal - (float) $this->descuento, 0), 2);
    }

    public function tipoVentaLabel(): string
    {
        return self::TIPOS_VENTA[$this->tipo_venta] ?? 'No especificado';
    }

    public static function tiposVentaValidos(): array
    {
        return array_keys(self::TIPOS_VENTA);
    }
}
