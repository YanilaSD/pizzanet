<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $privilegioId = DB::table('privilegios')->where('slug', 'ver-bitacora')->value('id');

        if (! $privilegioId) {
            $privilegioId = DB::table('privilegios')->insertGetId([
                'nombre' => 'Ver bitácora',
                'slug' => 'ver-bitacora',
                'descripcion' => 'Ver el registro de acciones de los usuarios',
                'estado' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $adminId = DB::table('roles')->where('nombre', 'Administrador')->value('id');

        if ($adminId && $privilegioId) {
            DB::table('rol_privilegio')->updateOrInsert(
                [
                    'rol_id' => $adminId,
                    'privilegio_id' => $privilegioId,
                ],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        $privilegioId = DB::table('privilegios')->where('slug', 'ver-bitacora')->value('id');

        if ($privilegioId) {
            DB::table('rol_privilegio')->where('privilegio_id', $privilegioId)->delete();
            DB::table('privilegios')->where('id', $privilegioId)->delete();
        }
    }
};
