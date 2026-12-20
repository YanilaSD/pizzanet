<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Bitácora habilitada
    |--------------------------------------------------------------------------
    |
    | Si es false, no se registra ninguna acción.
    |
    */
    'habilitada' => env('BITACORA_HABILITADA', true),

    /*
    |--------------------------------------------------------------------------
    | Registrar modificaciones
    |--------------------------------------------------------------------------
    |
    | Crear, actualizar, eliminar, login, logout, ventas, exportaciones, etc.
    |
    */
    'registrar_modificaciones' => env('BITACORA_REGISTRAR_MODIFICACIONES', true),

    /*
    |--------------------------------------------------------------------------
    | Registrar lecturas
    |--------------------------------------------------------------------------
    |
    | Consultas de listados, detalles y formularios. Déjalo en false para
    | registrar solo cambios. Cámbialo a true cuando quieras registrar todo.
    |
    */
    'registrar_lecturas' => env('BITACORA_REGISTRAR_LECTURAS', false),

];
