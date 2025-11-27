<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Terreno: Manzana ') . $terreno->manzana . ' / Lote ' . $terreno->lote }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Mostrar Errores de Validación --}}
                    <x-validation-errors class="mb-4" :errors="$errors" />

                    {{-- El formulario usa PUT para actualización y enctype para la imagen --}}
                    <form method="POST" action="{{ route('admin.terrenos.update', $terreno) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <h3 class="text-xl font-semibold mb-4 border-b pb-2">{{ __('Detalles Técnicos y Precios') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            {{-- 1. Manzana --}}
                            <div>
                                <x-input-label for="manzana" :value="__('Manzana')" />
                                <x-text-input id="manzana" class="block mt-1 w-full" type="text" name="manzana" :value="old('manzana', $terreno->manzana)" required autofocus />
                            </div>

                            {{-- 2. Lote --}}
                            <div>
                                <x-input-label for="lote" :value="__('Número de Lote')" />
                                <x-text-input id="lote" class="block mt-1 w-full" type="text" name="lote" :value="old('lote', $terreno->lote)" required />
                            </div>
                            
                            {{-- 3. Área m² --}}
                            <div>
                                <x-input-label for="area_m2" :value="__('Área (m²)')" />
                                <x-text-input id="area_m2" class="block mt-1 w-full" type="number" name="area_m2" :value="old('area_m2', $terreno->area_m2)" step="0.01" min="1" required />
                            </div>

                            {{-- 4. Precio por m² --}}
                            <div>
                                <x-input-label for="precio_m2" :value="__('Precio por m² ($)')" />
                                <x-text-input id="precio_m2" class="block mt-1 w-full" type="number" name="precio_m2" :value="old('precio_m2', $terreno->precio_m2)" step="0.01" min="0" required />
                            </div>
                            
                            {{-- 5. Precio Total --}}
                            <div>
                                <x-input-label for="precio_total" :value="__('Precio Total ($)')" />
                                <x-text-input id="precio_total" class="block mt-1 w-full" type="number" name="precio_total" :value="old('precio_total', $terreno->precio_total)" step="0.01" min="0" required />
                            </div>
                            
                            {{-- 6. Estado --}}
                            <div>
                                <x-input-label for="estado" :value="__('Estado de Venta')" />
                                <select name="estado" id="estado" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                                    @foreach (['Disponible', 'Reservado', 'Vendido'] as $estado)
                                        <option value="{{ $estado }}" @selected(old('estado', $terreno->estado) == $estado)>{{ $estado }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- 7. Foto Principal y Preview --}}
                            <div class="md:col-span-2 mt-4">
                                @if ($terreno->ruta_foto_principal)
                                    <p class="mb-2 text-sm font-medium">{{ __('Foto Actual:') }}</p>
                                    {{-- El helper asset() apunta a public/storage --}}
                                    <img src="{{ asset('storage/' . $terreno->ruta_foto_principal) }}" alt="Foto del Terreno" class="w-40 h-40 object-cover rounded-md mb-3 border">
                                @endif
                                
                                <x-input-label for="foto_principal" :value="__('Reemplazar Foto Principal (Máx 2MB)')" />
                                <x-text-input id="foto_principal" class="block mt-1 w-full" type="file" name="foto_principal" accept="image/*" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('admin.terrenos.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">{{ __('Cancelar') }}</a>
                            
                            <x-primary-button class="ml-4 bg-indigo-600 hover:bg-indigo-700">
                                {{ __('Actualizar Terreno') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>