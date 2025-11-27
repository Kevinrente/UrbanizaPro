<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Administración') }}
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            {{ __('Resumen Ejecutivo del Sitio Web UrbanizaPro.') }}
        </p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6">
                
                {{-- Aquí irían los widgets de conteo de Noticias, Terrenos, etc. --}}
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    {{-- Tarjeta de Ejemplo --}}
                    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-indigo-500">
                        <p class="text-sm font-medium text-gray-600">{{ __('Tareas de Gestión') }}</p>
                        <p class="text-3xl font-extrabold text-indigo-900 mt-1">✓</p>
                        <p class="text-xs text-gray-500 mt-2">Accede a los módulos del menú superior.</p>
                    </div>
                    
                </div>

                <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-semibold text-lg border-b pb-2 mb-4">{{ __('Bienvenido') }}</h3>
                        <p class="text-gray-700">Utiliza la navegación para actualizar precios, financiamiento y noticias de la urbanización.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>