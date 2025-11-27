<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Modelo de Casa:') . ' ' . $casa->modelo }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Mostrar Errores de Validación --}}
                    <x-validation-errors class="mb-4" :errors="$errors" />

                    {{-- El formulario usa PUT para actualización y enctype para la imagen --}}
                    <form method="POST" action="{{ route('admin.casas.update', $casa) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <h3 class="text-xl font-semibold mb-4 border-b pb-2">{{ __('Detalles de la Casa') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            {{-- 1. Modelo --}}
                            <div class="md:col-span-2">
                                <x-input-label for="modelo" :value="__('Nombre del Modelo de Casa')" />
                                <x-text-input id="modelo" class="block mt-1 w-full" type="text" name="modelo" :value="old('modelo', $casa->modelo)" required autofocus />
                            </div>

                            {{-- 2. Dirección (Opcional) --}}
                            <div class="md:col-span-2">
                                <x-input-label for="direccion" :value="__('Dirección / Ubicación (Opcional)')" />
                                <x-text-input id="direccion" class="block mt-1 w-full" type="text" name="direccion" :value="old('direccion', $casa->direccion)" />
                            </div>
                            
                            {{-- 3. Cuartos --}}
                            <div>
                                <x-input-label for="cuartos" :value="__('Número de Cuartos')" />
                                <x-text-input id="cuartos" class="block mt-1 w-full" type="number" name="cuartos" :value="old('cuartos', $casa->cuartos)" min="1" required />
                            </div>

                            {{-- 4. Baños (decimal) --}}
                            <div>
                                <x-input-label for="banos" :value="__('Número de Baños (Ej: 2.5)')" />
                                <x-text-input id="banos" class="block mt-1 w-full" type="number" name="banos" :value="old('banos', $casa->banos)" step="0.5" min="1" required />
                            </div>
                            
                            {{-- 5. Área de Construcción m² --}}
                            <div>
                                <x-input-label for="area_construccion_m2" :value="__('Área de Construcción (m²)')" />
                                <x-text-input id="area_construccion_m2" class="block mt-1 w-full" type="number" name="area_construccion_m2" :value="old('area_construccion_m2', $casa->area_construccion_m2)" step="0.01" min="1" required />
                            </div>
                            
                            {{-- 6. Precio Total --}}
                            <div>
                                <x-input-label for="precio_total" :value="__('Precio Total ($)')" />
                                <x-text-input id="precio_total" class="block mt-1 w-full" type="number" name="precio_total" :value="old('precio_total', $casa->precio_total)" step="0.01" min="0" required />
                            </div>
                            
                            {{-- 7. Estado --}}
                            <div class="md:col-span-2">
                                <x-input-label for="estado" :value="__('Estado de Venta')" />
                                <select name="estado" id="estado" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>
                                    @foreach (['Disponible', 'En Construcción', 'Vendido'] as $estado)
                                        <option value="{{ $estado }}" @selected(old('estado', $casa->estado) == $estado)>{{ $estado }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <h3 class="text-xl font-semibold mt-8 mb-4 border-b pb-2">{{ __('Gestión de Galería de Fotos') }}</h3>

                        {{-- 8. Fotos Existentes (Lógica de Conservación) --}}
                        <div class="mb-6 p-4 border rounded-lg bg-yellow-50/50">
                            <x-input-label :value="__('Fotos Actuales (Desmarca para Eliminar)')" class="text-lg mb-3" />
                            
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                                @forelse ($casa->rutas_fotos as $ruta)
                                    <div class="relative group">
                                        {{-- PREVIEW DE LA IMAGEN --}}
                                        <img src="{{ asset('storage/' . $ruta) }}" alt="Foto de la casa" class="w-full h-32 object-cover rounded-md border-2 group-hover:border-red-500 transition duration-300">
                                        
                                        {{-- CHECKBOX OCULTO QUE CONSERVA LA RUTA --}}
                                        <label class="absolute inset-0 cursor-pointer flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 bg-black/50 rounded-md">
                                            <input type="checkbox" name="fotos_existentes[]" value="{{ $ruta }}" checked 
                                                   class="w-6 h-6 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-red-500" 
                                                   title="Desmarcar para eliminar esta foto">
                                        </label>
                                        
                                        {{-- INDICADOR DE CONSERVACIÓN --}}
                                        <span class="absolute top-1 right-1 bg-white rounded-full p-1 text-xs text-green-600 font-bold shadow-md">
                                            ✔
                                        </span>
                                    </div>
                                @empty
                                    <p class="col-span-4 text-gray-500 italic">{{ __('No hay fotos subidas para este modelo.') }}</p>
                                @endforelse
                            </div>
                            <p class="mt-3 text-sm text-red-700">{{ __('Al desmarcar una foto, se eliminará permanentemente al guardar.') }}</p>
                        </div>

                        {{-- 9. Subir Nuevas Fotos --}}
                        <div class="mt-4 p-4 border rounded-lg bg-gray-50">
                            <x-input-label for="fotos" :value="__('Añadir Nuevas Fotos (Opcional)')" class="text-lg mb-2" />
                            <p class="text-sm text-gray-500 mb-2">{{ __('Seleccione archivos adicionales para añadirlos a la galería.') }}</p>
                            
                            <x-text-input id="fotos" class="block mt-1 w-full" type="file" name="fotos[]" accept="image/*" multiple />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('admin.casas.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">{{ __('Cancelar') }}</a>
                            
                            <x-primary-button class="ml-4 bg-green-600 hover:bg-green-700">
                                {{ __('Actualizar Modelo') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>