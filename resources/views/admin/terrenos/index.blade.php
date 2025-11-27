<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Terrenos (Lotes)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-end mb-4">
                        <a href="{{ route('admin.terrenos.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition duration-150">
                            {{ __('Registrar Nuevo Terreno') }}
                        </a>
                    </div>
                    
                    {{-- Tabla de Listado (Responsive con overflow-x-auto) --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Manzana / Lote') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Área (m²)') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Precio/m²') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Precio Total') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Estado') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Acciones') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($terrenos as $terreno)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $terreno->manzana }} / {{ $terreno->lote }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($terreno->area_m2, 2) }} m²</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ number_format($terreno->precio_m2, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">${{ number_format($terreno->precio_total, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $terreno->estado === 'Disponible' ? 'bg-green-100 text-green-800' : ($terreno->estado === 'Reservado' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                {{ $terreno->estado }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
    
                                            <a href="{{ route('admin.terrenos.edit', $terreno) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">{{ __('Editar') }}</a>
                                            
                                            {{-- BOTÓN PUBLICAR --}}
                                            @if ($terreno->estado === 'Disponible')
                                                <form action="{{ route('admin.terrenos.publish', $terreno) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Está seguro de publicar este terreno en la sección de Noticias?');">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-800 text-xs font-semibold mr-3">{{ __('Publicar') }}</button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 text-xs font-semibold mr-3">{{ __('No Publicable') }}</span>
                                            @endif
                                            
                                            {{-- Formulario de Eliminar --}}
                                            <form action="{{ route('admin.terrenos.destroy', $terreno) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Está seguro de eliminar este terreno?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-xs font-semibold">{{ __('Eliminar') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500 italic">{{ __('No hay terrenos registrados.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div> {{-- Cierra overflow-x-auto --}}

                    {{-- PAGINACIÓN --}}
                    {{-- Asume que la variable $terrenos fue paginada en el controlador --}}
                    <div class="mt-4">
                        {{ $terrenos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>