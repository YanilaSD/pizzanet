
<div>
    {{-- Selección de productos --}}
    <div class="mt-4 mb-4 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="md:col-span-2">
            <label for="producto_id" class="module-form-label">
                Producto
            </label>

            <flux:select
                name="producto_id"
                wire:model.live="producto_id"
                :error="$errors->first('producto_id')"
            >
                <option value="">Selecciona un producto</option>

                @forelse ($productosDisponibles as $producto)
                    @php
                        $enCarrito = $detalle[$producto['id']]['cantidad'] ?? 0;
                        $restante = max(($producto['stock'] ?? 0) - $enCarrito, 0);
                        $sinStock = $restante <= 0;
                    @endphp
                    <option
                        value="{{ $producto['id'] }}"
                        @disabled($sinStock)
                    >
                        {{ $producto['nombre'] }} /
                        {{ $producto['categoria'] }} /
                        Bs {{ $producto['precio'] }}
                        @if ($sinStock)
                            — Sin stock
                        @else
                            — Stock: {{ $restante }}
                        @endif
                    </option>
                @empty
                    <option value="">No hay productos disponibles</option>
                @endforelse
            </flux:select>
        </div>

        <div class="md:col-span-1">
            <label for="cantidad" class="module-form-label">
                Cantidad
            </label>

            <flux:input
                type="number"
                name="cantidad"
                wire:model.live="cantidad"
                min="1"
                :disabled="!$producto_id"
                :error="$errors->first('cantidad')"
            />

            <div class="min-h-5 mt-1">
                @if ($producto_id)
                    @php
                        $productoSeleccionado = collect($productosDisponibles)
                            ->firstWhere('id', (int) $producto_id);

                        $stockDisponible = $productoSeleccionado['stock'] ?? 0;
                        $enCarrito = $detalle[$producto_id]['cantidad'] ?? 0;
                        $restante = max($stockDisponible - $enCarrito, 0);
                    @endphp

                    @if ($productoSeleccionado)
                        <p class="text-xs {{ $restante > 0 ? 'text-gray-500 dark:text-gray-400' : 'text-red-500' }}">
                            @if ($restante > 0)
                                Stock disponible: {{ $restante }} de {{ $stockDisponible }}
                            @else
                                Sin stock disponible
                            @endif
                        </p>
                    @endif
                @endif

                @error('cantidad')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror

                @error('producto_id')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="md:col-span-1 flex flex-col">
            <label class="module-form-label">&nbsp;</label>

            <flux:button
                variant="primary"
                color="orange"
                id="btn-agregar"
                wire:click="agregarProducto"
                :disabled="!$this->puedeAgregarProducto()"
                wire:loading.attr="disabled"
                wire:target="agregarProducto"
                icon="plus"
                class="w-full"
            >
                Agregar Producto
            </flux:button>

            <div class="min-h-5 mt-1"></div>
        </div>
    </div>

    {{-- Detalle de la venta --}}
    <x-module-card-lg class="mt-4 !p-0">
        <div class="overflow-x-auto">
            <table class="module-report-table min-w-[700px]">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Subtotal</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($detalle as $p)
                        <tr class="module-table-tr">
                            <td class="module-table-td !px-4">
                                {{ $p['nombre'] }}
                            </td>

                            <td class="module-table-td !px-4">
                                {{ $p['cantidad'] }}
                            </td>

                            <td class="module-table-td !px-4">
                                Bs {{ number_format($p['precio_unitario'], 2) }}
                            </td>

                            <td class="module-table-td !px-4">
                                Bs {{ number_format($p['subtotal'], 2) }}
                            </td>

                            <td class="module-table-td !px-4">
                                <button
                                    type="button"
                                    wire:click="eliminarProducto({{ $p['id'] }})"
                                    wire:loading.attr="disabled"
                                    class="text-red-500 hover:text-red-700"
                                >
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="module-table-empty py-4">
                                Agrega productos a esta venta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-module-card-lg>

    {{-- Total provisional --}}
    <div class="mt-4 text-center md:text-right text-lg font-semibold">
        Total: Bs {{ number_format($total, 2) }}
    </div>

    {{-- Acciones --}}
    <div class="flex flex-col md:flex-row md:justify-end gap-3 mt-6">
        <flux:button
            class="w-full md:w-auto"
            variant="primary"
            color="red"
            wire:click="cancelarVenta"
            wire:loading.attr="disabled"
        >
            Cancelar Venta
        </flux:button>

        <flux:modal.trigger name="method-pay">
            <flux:button
                :disabled="count($detalle) === 0"
                class="w-full md:w-auto"
            >
                Ir al método de pago
            </flux:button>
        </flux:modal.trigger>
    </div>

    {{-- Modal de confirmación --}}
    <flux:modal
        name="method-pay"
        class="w-full max-w-2xl md:w-[640px]"
    >
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">
                    Confirmar venta
                </flux:heading>

                <flux:text class="mt-2">
                    Elige el tipo de venta, revisa los descuentos y el método de pago antes de confirmar.
                </flux:text>
            </div>

            {{-- Tipo de venta --}}
            <div>
                <label class="module-form-label">Tipo de venta</label>

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                    @foreach ($tipos_venta as $valor => $opcion)
                        @php
                            $seleccionado = $tipo_venta === $valor;
                        @endphp

                        <button
                            type="button"
                            wire:click="$set('tipo_venta', '{{ $valor }}')"
                            wire:loading.attr="disabled"
                            wire:target="tipo_venta"
                            class="flex min-h-[108px] flex-col items-center justify-center gap-1 rounded-xl border px-2 py-3 text-center transition
                                {{ $seleccionado
                                    ? 'border-orange-500 bg-orange-50 ring-2 ring-orange-500 dark:border-orange-400 dark:bg-orange-950/40'
                                    : 'border-zinc-200 bg-white hover:border-orange-300 hover:bg-orange-50/60 dark:border-zinc-700 dark:bg-zinc-800 dark:hover:border-orange-500/60 dark:hover:bg-zinc-800' }}"
                            aria-pressed="{{ $seleccionado ? 'true' : 'false' }}"
                        >
                            <flux:icon
                                name="{{ $opcion['icon'] }}"
                                class="size-6 {{ $seleccionado ? 'text-orange-600 dark:text-orange-400' : 'text-zinc-500 dark:text-zinc-300' }}"
                            />

                            <span class="text-xs font-semibold leading-tight {{ $seleccionado ? 'text-orange-800 dark:text-orange-200' : 'text-zinc-800 dark:text-white' }}">
                                {{ $opcion['label'] }}
                            </span>

                            <span class="text-[11px] leading-tight {{ $seleccionado ? 'text-orange-700 dark:text-orange-300' : 'text-zinc-500 dark:text-zinc-400' }}">
                                {{ $opcion['hint'] }}
                            </span>
                        </button>
                    @endforeach
                </div>

                @error('tipo_venta')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            @if ($tipo_venta === 'envio' && ! $cliente_puede_envio)
                <flux:callout icon="exclamation-triangle" variant="warning">
                    <flux:callout.heading>Para un envío debes identificar al cliente</flux:callout.heading>
                    <flux:text class="mt-1">
                        El repartidor necesita nombre y celular. Cierra esta ventana, busca el cliente por CI o regístralo, y vuelve a confirmar. Los productos de la venta se conservan.
                    </flux:text>
                    <x-slot name="actions">
                        @if (auth()->user()?->hasPrivilegeSlug('crear-cliente'))
                            <flux:button
                                size="sm"
                                href="{{ route('clientes.create', ['desde_venta' => 1]) }}"
                            >
                                Registrar cliente
                            </flux:button>
                        @endif
                    </x-slot>
                </flux:callout>
            @endif

            @if ($tipo_venta === 'envio')
                <div class="module-card-nested space-y-3 px-4 py-3">
                    <div>
                        <p class="module-card-label">Datos de envío</p>
                        <p class="module-card-sublabel mt-0.5">
                            Completa la dirección y el costo para calcular el total a cobrar.
                        </p>
                    </div>

                    @if ($cliente_puede_envio)
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <p class="module-form-label">Cliente</p>
                                <p class="text-sm text-zinc-900 dark:text-white">{{ $cliente->nombre }}</p>
                            </div>
                            <div>
                                <p class="module-form-label">Celular</p>
                                <p class="text-sm text-zinc-900 dark:text-white">{{ $cliente->celular }}</p>
                            </div>
                        </div>
                    @endif

                    <div>
                        <label for="envio_direccion" class="module-form-label">
                            Dirección <span class="text-red-500">*</span>
                        </label>
                        <flux:input
                            id="envio_direccion"
                            wire:model.live="envio_direccion"
                            placeholder="Calle, número y zona"
                        />
                        @error('envio_direccion')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="envio_referencia" class="module-form-label">
                                Referencia
                            </label>
                            <flux:input
                                id="envio_referencia"
                                wire:model.live="envio_referencia"
                                placeholder="Ej: frente a la plaza"
                            />
                            @error('envio_referencia')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="envio_costo" class="module-form-label">
                                Costo de envío <span class="text-red-500">*</span>
                            </label>
                            <flux:input
                                id="envio_costo"
                                type="number"
                                min="0"
                                step="0.01"
                                wire:model.live="envio_costo"
                                placeholder="0.00"
                            />
                            @error('envio_costo')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            @endif

            {{-- Método de pago --}}
            <div>
                <label class="module-form-label">Tipo de pago</label>

                <select
                    id="tipo_pago_id"
                    wire:model.live="tipo_pago_id"
                    class="block w-full h-10 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 rounded-md shadow-sm px-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                >
                    <option value="">Selecciona un tipo de pago</option>

                    @forelse ($tipo_pagos as $tipo_pago)
                        <option value="{{ $tipo_pago->id }}">
                            {{ $tipo_pago->nombre }}
                        </option>
                    @empty
                        <option value="" disabled>No hay tipos de pago activos</option>
                    @endforelse
                </select>

                @error('tipo_pago_id')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Promoción --}}
            <div>
                <label class="module-form-label">Promoción</label>

                <select
                    id="promocion_id"
                    wire:model.live="promocion_id"
                    @disabled($usar_puntos)
                    class="block w-full h-10 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 rounded-md shadow-sm px-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 disabled:opacity-60"
                >
                    <option value="">Sin promoción</option>

                    @forelse ($promociones as $promocion)
                        <option value="{{ $promocion->id }}">
                            {{ $promocion->nombre }} —
                            {{ rtrim(rtrim(number_format($promocion->descuento, 2, '.', ''), '0'), '.') }}% dto.
                            (hasta
                            {{ \Carbon\Carbon::parse($promocion->fecha_fin)->format('d/m/Y') }})
                        </option>
                    @empty
                        <option value="" disabled>No hay promociones activas</option>
                    @endforelse
                </select>

                @error('promocion_id')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror

                @if ($alerta_compra_minima)
                    <p class="mt-1 text-xs text-red-500">{{ $alerta_compra_minima }}</p>
                @endif

                @if ($usar_puntos)
                    <p class="mt-1 text-xs text-amber-600 dark:text-amber-400">
                        Para utilizar una promoción, desactiva primero el canje de puntos.
                    </p>
                @endif
            </div>

            {{-- Canje de puntos --}}
            @if ($cliente && ! $cliente->esAnonimo())
                @if ($puede_canjear && $canje_punto)
                    <div class="module-card-nested flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <p class="module-card-label text-green-800 dark:text-green-300">
                                Canje de puntos disponible
                            </p>

                            <p class="module-card-sublabel mt-0.5 text-green-600 dark:text-green-400">
                                El cliente tiene {{ $saldo_puntos }} puntos.
                                Canjear {{ $puntos_canje }}
                                puntos =
                                Bs {{ number_format($descuento_canje, 2) }} de descuento.
                                @if ($saldo_puntos > $puntos_canje)
                                    Quedan {{ $saldo_puntos - $puntos_canje }} puntos, insuficientes para otro canje.
                                @endif
                            </p>

                            @if ($usar_puntos && $puntos_canjeados > 0 && $puntos_canjeados < $puntos_canje)
                                <p class="mt-1 text-xs text-amber-700 dark:text-amber-300">
                                    El subtotal solo cubre {{ $puntos_canjeados }} puntos
                                    (Bs {{ number_format($descuento, 2) }}).
                                    El resto se mantiene en el saldo.
                                </p>
                            @endif
                        </div>

                        <flux:switch
                            wire:model.live="usar_puntos"
                            :disabled="!$puede_canjear || !empty($promocion_id)"
                        />
                    </div>
                @else
                    <div class="module-card-nested px-4 py-3">
                        <p class="module-card-label">
                            El cliente tiene {{ $saldo_puntos }} puntos.
                            No tiene puntos suficientes para realizar el canje.
                        </p>
                    </div>
                @endif

                @if ($promocion_id)
                    <p class="mt-1 text-xs text-amber-600 dark:text-amber-400">
                        Para canjear puntos, selecciona primero "Sin promoción".
                    </p>
                @endif

                @error('usar_puntos')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            @else
                <div class="module-card-nested px-4 py-3">
                    <p class="module-card-label">
                        Venta sin cliente: no aplica canje de puntos ni acumulación.
                    </p>
                </div>
            @endif

            {{-- Resumen de importes --}}
            <div
                class="module-card-nested space-y-2 px-4 py-3 text-sm"
                wire:key="resumen-{{ $promocion_id }}-{{ $usar_puntos ? '1' : '0' }}-{{ $descuento }}-{{ $costo_envio }}-{{ $total }}"
            >
                <div class="flex justify-between">
                    <span class="module-card-label">Subtotal</span>

                    <span class="text-gray-800 dark:text-gray-200">
                        Bs {{ number_format(collect($detalle)->sum('subtotal'), 2) }}
                    </span>
                </div>

                @if ($descuento > 0)
                    <div class="flex justify-between text-green-600 dark:text-green-400">
                        <span class="module-card-label">
                            Descuento aplicado
                            @if ($promocion_actual)
                                ({{ $promocion_actual->nombre }} {{ rtrim(rtrim(number_format($promocion_actual->descuento, 2, '.', ''), '0'), '.') }}%)
                            @elseif ($usar_puntos)
                                (Canje de {{ $puntos_canjeados }} puntos)
                            @endif
                        </span>

                        <span>
                            - Bs {{ number_format($descuento, 2) }}
                        </span>
                    </div>
                @endif

                @if ($tipo_venta === 'envio')
                    <div class="flex justify-between">
                        <span class="module-card-label">Consumo</span>
                        <span class="text-gray-800 dark:text-gray-200">
                            Bs {{ number_format($consumo, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="module-card-label">Costo de envío</span>
                        <span class="text-gray-800 dark:text-gray-200">
                            Bs {{ number_format($costo_envio, 2) }}
                        </span>
                    </div>
                @endif

                <div class="mt-1 flex justify-between border-t border-gray-200 pt-2 font-semibold text-gray-900 dark:border-gray-700 dark:text-white">
                    <span>Total a pagar</span>

                    <span>
                        Bs {{ number_format($total, 2) }}
                    </span>
                </div>
            </div>

            {{-- Confirmar --}}
            <flux:button
                :disabled="!$tipo_pago_id || !$tipo_venta || count($detalle) === 0 || ($tipo_venta === 'envio' && (!$cliente_puede_envio || blank($envio_direccion) || $envio_costo === null || $envio_costo === ''))"
                wire:click="confirmarVenta"
                wire:loading.attr="disabled"
                wire:target="confirmarVenta"
                class="w-full"
                type="button"
                color="green"
                variant="primary"
            >
                Completar venta — Bs {{ number_format($total, 2) }}
            </flux:button>
        </div>
    </flux:modal>
</div>
