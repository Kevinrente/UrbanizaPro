<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalles de Noticia') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-2xl font-bold mb-4">{{ $noticia->titulo }}</h3>

                    <div class="mb-6 text-sm text-gray-500 border-b pb-3">
                        <p>Publicado: {{ $noticia->fecha_publicacion->format('d M Y') }}</p>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $noticia->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $noticia->activo ? 'ACTIVO' : 'BORRADOR' }}
                        </span>
                    </div>

                    <div class="prose max-w-none">
                        <p class="text-gray-700 whitespace-pre-line">{{ $noticia->contenido }}</p>
                    </div>

                    <div class="flex justify-start mt-6 border-t pt-4">
                        <a href="{{ route('admin.noticias.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded transition duration-150">
                            {{ __('Volver al Listado') }}
                        </a>
                        <a href="{{ route('admin.noticias.edit', $noticia) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition duration-150 ml-3">
                            {{ __('Editar Noticia') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>