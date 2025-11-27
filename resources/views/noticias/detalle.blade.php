<x-guest-layout>
    <div class="max-w-4xl mx-auto py-12 px-4">
        
        <h1 class="text-3xl font-bold mb-4">{{ $noticia->titulo }}</h1>
        <p class="text-sm text-gray-600 mb-6">Publicado: {{ $noticia->fecha_publicacion->format('d M Y') }}</p>
        
        @if ($noticia->foto_principal)
            <img src="{{ asset('storage/' . $noticia->foto_principal) }}" 
                alt="Imagen de la Noticia" 
                class="w-full h-96 object-cover rounded-lg mb-6">
        @endif

        <div class="prose max-w-none">
            <p>{{ $noticia->contenido }}</p>
        </div>
        
        <a href="{{ route('noticias.public') }}" class="mt-8 inline-block text-indigo-600 hover:text-indigo-800">← Volver a Novedades</a>
    </div>
</x-guest-layout>