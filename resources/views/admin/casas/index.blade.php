<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Casas (Modelos)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-end mb-4">
                        <a href="{{ route('admin.casas.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition duration-150">
                            {{ __('Registrar Nuevo Modelo de Casa') }}
                        </a>
                    </div>
                    
                    {{-- Tabla de Listado (Responsive con overflow-x-auto) --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Modelo / Dirección') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Cuartos/Baños') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Área (m²)') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Precio Total') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Estado') }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Acciones') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($casas as $casa)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $casa->modelo }}
                                            <p class="text-xs text-gray-500">{{ $casa->direccion ?? 'Sin asignar' }}</p>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $casa->cuartos }} Hab. / {{ number_format($casa->banos, 1) }} Baños
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($casa->area_construccion_m2, 2) }} m²</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">${{ number_format($casa->precio_total, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $casa->estado === 'Disponible' ? 'bg-green-100 text-green-800' : ($casa->estado === 'Reservado' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                {{ $casa->estado }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('admin.casas.edit', $casa) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">{{ __('Editar') }}</a>
                                            
                                            {{-- BOTÓN PUBLICAR --}}
                                            @if ($casa->estado === 'Disponible' || $casa->estado === 'En Construcción')
                                                <form action="{{ route('admin.casas.publish', $casa) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Está seguro de publicar este modelo de casa en la sección de Noticias?');">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-800 text-xs font-semibold mr-3">{{ __('Publicar') }}</button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 text-xs font-semibold mr-3">{{ __('No Publicable') }}</span>
                                            @endif
                                            
                                            {{-- Formulario de Eliminar (asumiendo que ya existe) --}}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500 italic">{{ __('No hay modelos de casas registrados.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div> {{-- Cierra overflow-x-auto --}}

                    {{-- PAGINACIÓN --}}
                    <div class="mt-4">
                        {{ $casas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>