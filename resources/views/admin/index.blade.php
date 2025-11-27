<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Noticias y Novedades') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-end mb-4">
                        <a href="{{ route('admin.noticias.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition duration-150">
                            {{ __('Crear Nueva Noticia') }}
                        </a>
                    </div>
                    
                    {{-- Tabla de Listado --}}
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Título') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Fecha Pub.') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Estado') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Acciones') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($noticias as $noticia)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $noticia->titulo }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $noticia->fecha_publicacion }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $noticia->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $noticia->activo ? 'Activa' : 'Borrador' }}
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
                                        
                                        {{-- Formulario de Eliminar (asumiendo que ya existe) --}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500 italic">{{ __('No hay noticias registradas.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- PAGINACIÓN --}}
                    <div class="mt-4">
                        {{ $noticias->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>