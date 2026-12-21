<x-layouts.app>
    <x-card-header
        title="Gestión de Envíos"
        description="Consulta y da seguimiento a los pedidos con entrega a domicilio."
    />

    @if (session('success'))
        <div class="module-alert-success" role="alert">
            <strong class="font-bold">¡Éxito!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <x-data-table
        title="Envío"
        description="Listado de envíos registrados desde las ventas"
    >
        <x-slot name="head">
            <th>ID</th>
            <th>Venta</th>
            <th>Cliente</th>
            <th>Dirección</th>
            <th>Costo</th>
            <th>Situación</th>
            <th>Salida</th>
            <th>Entrega</th>
            <th class="text-right">Acciones</th>
        </x-slot>

        <x-slot name="body">
            @forelse ($envios as $envio)
                <tr class="module-table-tr">
                    <td class="module-table-td-index">
                        {{ $envio->id }}
                    </td>

                    <td class="module-table-td-primary">
                        #{{ $envio->venta_id }}
                    </td>

                    <td class="module-table-td">
                        {{ $envio->venta?->cliente?->nombre ?? 'SIN NOMBRE' }}
                    </td>

                    <td class="module-table-td">
                        <p>{{ $envio->direccion }}</p>
                        @if (filled($envio->referencia))
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $envio->referencia }}</p>
                        @endif
                    </td>

                    <td class="module-table-td whitespace-nowrap">
                        Bs {{ number_format($envio->costo, 2) }}
                    </td>

                    <td class="module-table-td whitespace-nowrap">
                        <flux:badge color="{{ $envio->situacionColor() }}">
                            {{ $envio->situacionLabel() }}
                        </flux:badge>
                    </td>

                    <td class="module-table-td whitespace-nowrap">
                        {{ $envio->fecha_salida?->format('d/m/Y H:i') ?? '—' }}
                    </td>

                    <td class="module-table-td whitespace-nowrap">
                        {{ $envio->fecha_entrega?->format('d/m/Y H:i') ?? '—' }}
                    </td>

                    <td class="module-table-td-actions">
                        <a href="{{ route('envios.show', $envio) }}"
                           class="module-icon-btn-blue"
                           title="Ver">
                            <flux:icon name="eye" />
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="module-table-empty">
                        No hay envíos registrados.
                    </td>
                </tr>
            @endforelse
        </x-slot>

        <x-slot name="pagination">
            {{ $envios->links() }}
        </x-slot>
    </x-data-table>
</x-layouts.app>
