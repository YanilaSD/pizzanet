<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trabajador extends Model
{
    protected $table = 'trabajadores';

    protected $fillable = [
        'nombre',
        'fecha_ingreso',
        'estado',
        'ci',
        'celular',
        'cargo',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'estado' => 'integer',
    ];
}
