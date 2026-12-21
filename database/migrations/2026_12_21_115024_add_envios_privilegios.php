<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @var list<array{nombre: string, slug: string, descripcion: string}>
     */
    private array $privilegios = [
        ['nombre' => 'Ver envíos', 'slug' => 'ver-envios', 'descripcion' => 'Ver listado de envíos'],
        ['nombre' => 'Ver detalle envío', 'slug' => 'ver-detalle-envio', 'descripcion' => 'Ver detalle de envío'],
        ['nombre' => 'Actualizar envío', 'slug' => 'actualizar-envio', 'descripcion' => 'Marcar salida o entrega de un envío'],
    ];

    public function up(): void
    {
        $adminId = DB::table('roles')->where('nombre', 'Administrador')->value('id');
        $cajeroId = DB::table('roles')->where('nombre', 'Cajero')->value('id');

        foreach ($this->privilegios as $privilegio) {
            $privilegioId = DB::table('privilegios')->where('slug', $privilegio['slug'])->value('id');

            if (! $privilegioId) {
                $privilegioId = DB::table('privilegios')->insertGetId([
                    ...$privilegio,
                    'estado' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach (array_filter([$adminId, $cajeroId]) as $rolId) {
                DB::table('rol_privilegio')->updateOrInsert(
                    [
                        'rol_id' => $rolId,
                        'privilegio_id' => $privilegioId,
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        $slugs = array_column($this->privilegios, 'slug');
        $privilegioIds = DB::table('privilegios')->whereIn('slug', $slugs)->pluck('id');

        if ($privilegioIds->isNotEmpty()) {
            DB::table('rol_privilegio')->whereIn('privilegio_id', $privilegioIds)->delete();
            DB::table('privilegios')->whereIn('id', $privilegioIds)->delete();
        }
    }
};
