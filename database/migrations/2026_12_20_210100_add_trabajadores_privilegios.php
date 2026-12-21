<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @var list<array{nombre: string, slug: string, descripcion: string}>
     */
    private array $privilegios = [
        ['nombre' => 'Ver trabajadores', 'slug' => 'ver-trabajadores', 'descripcion' => 'Ver listado de trabajadores'],
        ['nombre' => 'Crear trabajador', 'slug' => 'crear-trabajador', 'descripcion' => 'Formulario para crear trabajador'],
        ['nombre' => 'Guardar trabajador', 'slug' => 'guardar-trabajador', 'descripcion' => 'Registrar nuevo trabajador'],
        ['nombre' => 'Ver detalle trabajador', 'slug' => 'ver-detalle-trabajador', 'descripcion' => 'Ver detalle de trabajador'],
        ['nombre' => 'Editar trabajador', 'slug' => 'editar-trabajador', 'descripcion' => 'Formulario para editar trabajador'],
        ['nombre' => 'Actualizar trabajador', 'slug' => 'actualizar-trabajador', 'descripcion' => 'Actualizar trabajador'],
        ['nombre' => 'Eliminar trabajador', 'slug' => 'eliminar-trabajador', 'descripcion' => 'Eliminar trabajador'],
    ];

    public function up(): void
    {
        $adminId = DB::table('roles')->where('nombre', 'Administrador')->value('id');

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
