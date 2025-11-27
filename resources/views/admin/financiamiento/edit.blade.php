<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Plan:') . ' ' . $financiamiento->nombre_plan }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <x-validation-errors class="mb-4" :errors="$errors" />

                    <form method="POST" action="{{ route('admin.financiamiento.update', $financiamiento) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div>
                                <x-input-label for="nombre_plan" :value="__('Nombre del Plan')" />
                                <x-text-input id="nombre_plan" class="block mt-1 w-full" type="text" name="nombre_plan" :value="old('nombre_plan', $financiamiento->nombre_plan)" required autofocus />
                            </div>

                            <div>
                                <x-input-label for="tasa_interes" :value="__('Tasa de Interés (%)')" />
                                <x-text-input id="tasa_interes" class="block mt-1 w-full" type="number" name="tasa_interes" :value="old('tasa_interes', $financiamiento->tasa_interes)" step="0.001" min="0" required />
                            </div>

                            <div>
                                <x-input-label for="plazo_maximo_meses" :value="__('Plazo Máximo (Meses)')" />
                                <x-text-input id="plazo_maximo_meses" class="block mt-1 w-full" type="number" name="plazo_maximo_meses" :value="old('plazo_maximo_meses', $financiamiento->plazo_maximo_meses)" min="12" required />
                            </div>
                            
                            <div>
                                <x-input-label for="monto_minimo" :value="__('Monto Mínimo de Crédito ($)')" />
                                <x-text-input id="monto_minimo" class="block mt-1 w-full" type="number" name="monto_minimo" :value="old('monto_minimo', $financiamiento->monto_minimo)" step="0.01" min="0" required />
                            </div>

                        </div>
                        
                        <div class="mt-4">
                            <x-input-label for="descripcion" :value="__('Descripción del Plan')" />
                            <textarea id="descripcion" name="descripcion" rows="3" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">{{ old('descripcion', $financiamiento->descripcion) }}</textarea>
                        </div>
                        
                        <div class="mt-4 flex items-center">
                            <input type="checkbox" name="activo" id="activo" value="1" @checked(old('activo', $financiamiento->activo)) class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500">
                            <x-input-label for="activo" class="ml-2" :value="__('Activo (Visible en página pública)')" />
                        </div>
                        
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('admin.financiamiento.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">{{ __('Cancelar') }}</a>
                            
                            <x-primary-button class="ml-4 bg-green-600 hover:bg-green-700">
                                {{ __('Actualizar Plan') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>