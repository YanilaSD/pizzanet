<x-layouts.app>
    <x-card-header
        title="Gestión de Trabajadores"
        description="Registra y gestiona todos los trabajadores del sistema."
        button-text="Nuevo trabajador"
        :button-link="route('trabajadores.create')"
    />

    @if (session('success'))
        <div class="module-alert-success" role="alert">
            <strong class="font-bold">¡Éxito!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <x-data-table
        title="Trabajador"
        description="Listado de los trabajadores registrados"
    >
        <x-slot name="head">
            <th>ID</th>
            <th>Nombre</th>
            <th>CI</th>
            <th>Celular</th>
            <th>Cargo</th>
            <th>Fecha de ingreso</th>
            <th>Estado</th>
            <th class="text-right">Acciones</th>
        </x-slot>

        <x-slot name="body">
            @forelse ($trabajadores as $trabajador)
                <tr class="module-table-tr">
                    <td class="module-table-td-index">
                        {{ $trabajador->id }}
                    </td>

                    <td class="module-table-td-primary">
                        {{ $trabajador->nombre }}
                    </td>

                    <td class="module-table-td">
                        {{ $trabajador->ci }}
                    </td>

                    <td class="module-table-td">
                        {{ $trabajador->celular }}
                    </td>

                    <td class="module-table-td">
                        {{ $trabajador->cargo }}
                    </td>

                    <td class="module-table-td">
                        {{ $trabajador->fecha_ingreso?->format('d/m/Y') }}
                    </td>

                    <td class="px-6 py-4">
                        <flux:badge color="{{ $trabajador->estado == 1 ? 'green' : 'red' }}">
                            {{ $trabajador->estado == 1 ? 'Activo' : 'Inactivo' }}
                        </flux:badge>
                    </td>

                    <td class="module-table-td-actions">
                        <a href="{{ route('trabajadores.edit', $trabajador) }}"
                           class="module-icon-btn-blue">
                            <flux:icon name="pencil-square" />
                        </a>
                        @if($trabajador->estado == '1')
                            <a href="{{ route('trabajadores.destroy', $trabajador) }}"
                               data-confirm=""
                               data-confirm-title="¿Eliminar al trabajador {{ $trabajador->nombre }}?"
                               data-confirm-variant="danger"
                               class="module-icon-btn-red">
                                <flux:icon name="trash" />
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="module-table-empty">
                        No hay trabajadores registrados en el sistema.
                    </td>
                </tr>
            @endforelse
        </x-slot>

        <x-slot name="pagination">
            {{ $trabajadores->links() }}
        </x-slot>
    </x-data-table>

</x-layouts.app>
