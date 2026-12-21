<x-layouts.app>

    <div class="p-6">

        <div class="mb-6">
            <h1 class="module-page-title text-2xl">
                Reporte Ventas
            </h1>
            <p class="module-body-text">
                Consulta y analiza las ventas del sistema.
            </p>
        </div>

        <form method="GET"
              class="module-card-lg mb-6 grid grid-cols-1 gap-4 md:grid-cols-5">

            <div>
                <label class="module-form-label">
                    Desde
                </label>

                <input
                    type="date"
                    name="desde"
                    value="{{ request('desde') ?? now()->format('Y-m-d') }}"
                    class="module-input-native px-2 py-1">
            </div>

            <div>
                <label class="module-form-label">Hasta</label>
                <input type="date"
                       name="hasta"
                       value="{{ request('hasta') ?? now()->format('Y-m-d') }}"
                       class="module-input-native px-2 py-1">
            </div>

            <div>
                <label class="module-form-label">Tipo de Pago</label>
                <flux:select name="tipo_pago_id">
                    <flux:select.option value="" selected>Todos</flux:select.option>
                    @foreach($tipoPagos as $tp)
                        <flux:select.option value="{{ $tp->id }}" :selected="request('tipo_pago_id') == $tp->id">
                            {{ $tp->nombre }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </div>

            <div>
                <label class="module-form-label">Estado</label>
                <flux:select name="estado">
                    <flux:select.option value="" selected>Todos</flux:select.option>
                    <flux:select.option value="1" :selected="request('estado') === '1'">
                        Completada
                    </flux:select.option>
                    <flux:select.option value="0" :selected="request('estado') === '0'">
                        Anulada
                    </flux:select.option>
                </flux:select>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-end md:col-span-5">

                <button 
                    type="submit"
                    class="w-full bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition cursor-pointer"
                >
                    Filtrar
                </button>

                <button 
                    type="submit"
                    formaction="{{ route('reportes.ventas.pdf') }}"
                    class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center justify-center gap-2 cursor-pointer"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" 
                         class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 4v16m8-8H4" />
                    </svg>
                    PDF
                </button>

            </div>

        </form>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

            <x-module-card>
                <p class="module-card-label">Total Vendido</p>
                <p class="text-2xl font-bold text-orange-600">
                    Bs {{ number_format($total ?? 0, 2) }}
                </p></x-module-card>

            <x-module-card>
                <p class="module-card-label">Total Descuentos</p>
                <p class="text-2xl font-bold text-red-600">
                    {{ $descuentos > 0 ? '- ' : '' }}Bs {{ number_format($descuentos ?? 0, 2) }}
                </p></x-module-card>

            <x-module-card>
                <p class="module-card-label">Cantidad de Ventas</p>
                <p class="text-2xl font-bold text-green-600">
                    {{ isset($ventas) ? $ventas->count() : 0 }}
                </p></x-module-card>

        </div>

        <x-module-card-lg class="overflow-hidden !p-0">

            <div class="module-table-scroll">
            <table class="module-report-table">
                <thead>
                    <tr>
                        <th class="p-4">#</th>
                        <th class="p-4">Cliente</th>
                        <th class="p-4">Fecha</th>
                        <th class="p-4">Subtotal</th>
                        <th class="p-4">Descuento</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Tipo Pago</th>
                        <th class="p-4">Tipo de venta</th>
                        <th class="p-4">Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ventas as $v)
                        <tr>
                            <td class="p-4">#{{ $v->id }}</td>

                            <td class="p-4">
                                {{ $v->cliente->nombre ?? '-' }}
                            </td>

                            <td class="p-4">
                                {{ $v->created_at->format('d/m/Y') }}
                            </td>

                            <td class="p-4">
                                Bs {{ number_format($v->subtotal, 2) }}
                            </td>

                            <td class="p-4 {{ $v->descuento > 0 ? 'text-red-600 dark:text-red-400' : 'module-muted' }}">
                            {{ $v->descuento > 0 ? '- ' : '' }}Bs {{ number_format($v->descuento ?? 0, 2) }}
                            </td>

                            <td class="p-4 font-semibold">
                                Bs {{ number_format($v->total, 2) }}
                            </td>

                            <td class="p-4">
                                {{ $v->tipoPago->nombre ?? '-' }}
                            </td>

                            <td class="p-4">
                                {{ $v->tipoVentaLabel() }}
                            </td>

                            <td class="p-4">
                                @if($v->estado == 1)
                                    <span class="module-status-badge-green">
                                        Completada
                                    </span>
                                @else
                                    <span class="module-status-badge-red">
                                        Anulada
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9"
                                class="module-table-empty p-6">
                                No existen ventas para mostrar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
            </div>
</x-module-card-lg>

    </div>

</x-layouts.app>
