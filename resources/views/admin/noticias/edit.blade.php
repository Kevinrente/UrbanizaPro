<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Noticia:') . ' ' . $noticia->titulo }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <x-validation-errors class="mb-4" :errors="$errors" />

                    <form method="POST" action="{{ route('admin.noticias.update', $noticia) }}">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <x-input-label for="titulo" :value="__('Título')" />
                            <x-text-input id="titulo" class="block mt-1 w-full" type="text" name="titulo" :value="old('titulo', $noticia->titulo)" required autofocus />
                        </div>
                        
                        <div class="mt-4">
                            <x-input-label for="contenido" :value="__('Contenido Detallado')" />
                            <textarea id="contenido" name="contenido" rows="6" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" required>{{ old('contenido', $noticia->contenido) }}</textarea>
                        </div>
                        
                        <div class="mt-4">
                            <x-input-label for="fecha_publicacion" :value="__('Fecha de Publicación')" />
                            <x-text-input id="fecha_publicacion" class="block mt-1 w-full" type="date" name="fecha_publicacion" :value="old('fecha_publicacion', $noticia->fecha_publicacion->format('Y-m-d'))" required />
                        </div>
                        
                        <div class="mt-4 flex items-center">
                            <input type="checkbox" name="activo" id="activo" value="1" @checked(old('activo', $noticia->activo)) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <x-input-label for="activo" class="ml-2" :value="__('Publicar ahora (Activo)')" />
                        </div>
                        
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('admin.noticias.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">{{ __('Cancelar') }}</a>
                            
                            <x-primary-button class="ml-4">
                                {{ __('Actualizar Noticia') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>