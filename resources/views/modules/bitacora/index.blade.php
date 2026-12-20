<x-layouts.app>
    <x-card-header
        title="Bitácora"
        description="Consulta las acciones realizadas por los usuarios del sistema"
    />

    <x-data-table
        title="Registro de acciones"
        description="Historial de operaciones realizadas por usuarios autenticados"
    >
        <x-slot name="actions">
            <form method="GET" action="{{ route('bitacora.index') }}" class="flex w-full flex-col gap-2">
                <flux:input
                    name="search"
                    icon="magnifying-glass"
                    placeholder="Buscar en bitácora"
                    :value="request('search')"
                    class="w-full"
                />

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                    <flux:select name="usuario_id">
                        <flux:select.option value="">Todos los usuarios</flux:select.option>
                        @foreach ($usuarios as $usuario)
                            <flux:select.option value="{{ $usuario->id }}" :selected="request('usuario_id') == $usuario->id">
                                {{ $usuario->name }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:select name="modulo">
                        <flux:select.option value="">Todos los módulos</flux:select.option>
                        @foreach ($modulos as $modulo)
                            <flux:select.option value="{{ $modulo }}" :selected="request('modulo') === $modulo">
                                {{ $modulo }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:select name="accion">
                        <flux:select.option value="">Todas las acciones</flux:select.option>
                        @foreach ($acciones as $accion)
                            <flux:select.option value="{{ $accion }}" :selected="request('accion') === $accion">
                                {{ $accion }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                </div>

                <div class="flex justify-end">
                    <flux:button type="submit" variant="primary" class="module-header-primary">
                        Filtrar
                    </flux:button>
                </div>
            </form>
        </x-slot>

        <x-slot name="head">
            <th>#</th>
            <th>Fecha</th>
            <th>Usuario</th>
            <th>Acción</th>
            <th>Módulo</th>
            <th>IP</th>
            <th>Descripción</th>
        </x-slot>

        <x-slot name="body">
            @forelse ($bitacoras as $bitacora)
                <tr class="module-table-tr">
                    <td class="module-table-td-index">
                        {{ $bitacoras->firstItem() + $loop->index }}
                    </td>
                    <td class="module-table-td">
                        {{ $bitacora->created_at?->format('d/m/Y H:i:s') }}
                    </td>
                    <td class="module-table-td-primary">
                        {{ $bitacora->usuario?->name ?? 'Usuario eliminado' }}
                    </td>
                    <td class="module-table-td">
                        <flux:badge color="gray">{{ $bitacora->accion }}</flux:badge>
                    </td>
                    <td class="module-table-td">
                        {{ $bitacora->modulo }}
                    </td>
                    <td class="module-table-td">
                        {{ $bitacora->ip }}
                    </td>
                    <td class="module-table-td">
                        {{ $bitacora->descripcion }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="module-table-empty">
                        No hay registros en la bitácora.
                    </td>
                </tr>
            @endforelse
        </x-slot>

        <x-slot name="pagination">
            {{ $bitacoras->links() }}
        </x-slot>
    </x-data-table>
</x-layouts.app>
