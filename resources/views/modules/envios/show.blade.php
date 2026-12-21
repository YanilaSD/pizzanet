<x-layouts.app>
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="module-page-title">Envío #{{ $envio->id }}</h1>
            <p class="module-card-sublabel mt-1">
                Seguimiento del pedido #{{ $envio->venta_id }}
            </p>
        </div>

        <a href="{{ route('envios.index') }}">
            <flux:button variant="outline">Volver</flux:button>
        </a>
    </div>

    @if (session('success'))
        <div class="module-alert-success mb-4" role="alert">
            <strong class="font-bold">¡Éxito!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-module-card-lg class="space-y-4 lg:col-span-2">
            <div class="flex flex-wrap items-center gap-2">
                <flux:badge color="{{ $envio->situacionColor() }}">
                    {{ $envio->situacionLabel() }}
                </flux:badge>
                <flux:badge color="orange">
                    {{ $envio->venta?->tipoVentaLabel() ?? 'Envío' }}
                </flux:badge>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="module-form-label">Cliente</p>
                    <p class="text-zinc-900 dark:text-white">
                        {{ $envio->venta?->cliente?->nombre ?? 'SIN NOMBRE' }}
                    </p>
                </div>

                <div>
                    <p class="module-form-label">Celular</p>
                    <p class="text-zinc-900 dark:text-white">
                        {{ $envio->venta?->cliente?->celular ?? '—' }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="module-form-label">Dirección</p>
                    <p class="text-zinc-900 dark:text-white">{{ $envio->direccion }}</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="module-form-label">Referencia</p>
                    <p class="text-zinc-900 dark:text-white">
                        {{ filled($envio->referencia) ? $envio->referencia : 'Sin referencia' }}
                    </p>
                </div>

                <div>
                    <p class="module-form-label">Costo de envío</p>
                    <p class="text-zinc-900 dark:text-white">
                        Bs {{ number_format($envio->costo, 2) }}
                    </p>
                </div>

                <div>
                    <p class="module-form-label">Total de la venta</p>
                    <p class="text-zinc-900 dark:text-white">
                        Bs {{ number_format($envio->venta?->total ?? 0, 2) }}
                    </p>
                </div>

                <div>
                    <p class="module-form-label">Fecha de salida</p>
                    <p class="text-zinc-900 dark:text-white">
                        {{ $envio->fecha_salida?->format('d/m/Y H:i') ?? 'Pendiente' }}
                    </p>
                </div>

                <div>
                    <p class="module-form-label">Fecha de entrega</p>
                    <p class="text-zinc-900 dark:text-white">
                        {{ $envio->fecha_entrega?->format('d/m/Y H:i') ?? 'Pendiente' }}
                    </p>
                </div>
            </div>
        </x-module-card-lg>

        <x-module-card-lg class="space-y-4">
            <div>
                <h2 class="module-card-title">Acciones</h2>
                <p class="module-card-sublabel mt-1">
                    Marca la salida y la entrega cuando ocurran.
                </p>
            </div>

            @if (! $envio->fecha_salida)
                <form action="{{ route('envios.salida', $envio) }}" method="POST">
                    @csrf
                    <flux:button type="submit" variant="primary" color="orange" class="w-full">
                        Marcar salida
                    </flux:button>
                </form>
            @elseif (! $envio->fecha_entrega)
                <form action="{{ route('envios.entrega', $envio) }}" method="POST">
                    @csrf
                    <flux:button type="submit" variant="primary" color="green" class="w-full">
                        Marcar entrega
                    </flux:button>
                </form>
            @else
                <p class="text-sm text-zinc-600 dark:text-zinc-300">
                    Este envío ya fue entregado.
                </p>
            @endif

            <a href="{{ route('ventas.show', $envio->venta_id) }}" class="block">
                <flux:button variant="outline" class="w-full">
                    Ver voucher
                </flux:button>
            </a>
        </x-module-card-lg>
    </div>

    <x-module-card-lg class="mt-6 !p-0">
        <div class="border-b border-zinc-200 p-6 dark:border-zinc-800">
            <h2 class="module-card-title">Productos del pedido</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="module-report-table min-w-[640px]">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($envio->venta?->detalleVentas ?? [] as $detalle)
                        <tr class="module-table-tr">
                            <td class="module-table-td !px-4">
                                {{ $detalle->producto->nombre ?? 'Producto eliminado' }}
                            </td>
                            <td class="module-table-td !px-4">
                                {{ $detalle->cantidad }}
                            </td>
                            <td class="module-table-td !px-4">
                                Bs {{ number_format($detalle->precio_unitario, 2) }}
                            </td>
                            <td class="module-table-td !px-4">
                                Bs {{ number_format($detalle->subtotal, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="module-table-empty py-4">
                                No hay productos en esta venta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-module-card-lg>
</x-layouts.app>
