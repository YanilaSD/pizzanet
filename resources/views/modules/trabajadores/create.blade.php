<x-layouts.app>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <strong class="font-bold">¡Ups!</strong>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <x-module-card-lg title="Nuevo Trabajador" description="Completa el formulario para registrar un nuevo trabajador.">
        <form action="{{ route('trabajadores.store') }}" method="POST">
            @csrf

            <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0 mb-6">
                <div class="md:flex-[1]">
                    <label for="nombre" class="module-form-label">Nombre <span class="text-red-500">*</span></label>
                    <flux:input
                        id="nombre"
                        name="nombre"
                        placeholder="Nombre del trabajador"
                        value="{{ old('nombre') }}"
                        required
                    />
                </div>

                <div class="md:flex-[1]">
                    <label for="ci" class="module-form-label">CI <span class="text-red-500">*</span></label>
                    <flux:input
                        id="ci"
                        name="ci"
                        placeholder="Ej: 1234567"
                        value="{{ old('ci') }}"
                        required
                    />
                </div>
            </div>

            <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0 mb-6">
                <div class="md:flex-[1]">
                    <label for="celular" class="module-form-label">Celular <span class="text-red-500">*</span></label>
                    <flux:input
                        id="celular"
                        name="celular"
                        placeholder="Ej: 7XXXXXXX"
                        value="{{ old('celular') }}"
                        inputmode="tel"
                        required
                    />
                </div>

                <div class="md:flex-[1]">
                    <label for="cargo" class="module-form-label">Cargo <span class="text-red-500">*</span></label>
                    <flux:input
                        id="cargo"
                        name="cargo"
                        placeholder="Ej: Cajero"
                        value="{{ old('cargo') }}"
                        required
                    />
                </div>

                <div class="md:flex-[1]">
                    <label for="fecha_ingreso" class="module-form-label">Fecha de ingreso <span class="text-red-500">*</span></label>
                    <flux:input
                        id="fecha_ingreso"
                        name="fecha_ingreso"
                        type="date"
                        value="{{ old('fecha_ingreso') }}"
                        required
                    />
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('trabajadores.index') }}">
                    <flux:button variant="primary" color="gray">Volver</flux:button>
                </a>
                <flux:button variant="primary" color="orange" type="submit">Guardar</flux:button>
            </div>
        </form>
    </x-module-card-lg>
</x-layouts.app>
