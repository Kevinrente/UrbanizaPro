<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noticias y Novedades - UrbanizaPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">

    {{-- BARRA DE NAVEGACIÓN PÚBLICA (Aquí se enlazarían Terrenos y Financiamiento) --}}
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" class="text-2xl font-bold text-indigo-600">{{ __('UrbanizaPro') }}</a>
            <div class="hidden sm:flex space-x-4">
                <a href="{{ route('noticias.public') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Noticias</a>
                <a href="/login" class="text-white bg-green-500 hover:bg-green-600 px-4 py-2 rounded-lg font-medium transition">Login Admin</a>
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <div class="bg-indigo-700 text-white py-16">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="text-4xl lg:text-5xl font-extrabold mb-4">{{ __('Novedades de la Urbanización') }}</h1>
            <p class="text-lg opacity-80">{{ __('Conoce el progreso de tu futuro hogar.') }}</p>
        </div>
    </div>

    {{-- CONTENIDO DE NOTICIAS (GRID RESPONSIVE) --}}
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        
        @if ($noticias->isEmpty())
            <p class="text-center text-gray-500 text-xl">{{ __('No hay noticias publicadas en este momento.') }}</p>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($noticias as $noticia)
            
            {{-- TARJETA LLAMATIVA --}}
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition duration-300 overflow-hidden">
                <div class="p-6">
                    <span class="text-sm font-semibold text-indigo-600">{{ $noticia->fecha_publicacion->format('d M Y') }}</span>
                    <h2 class="text-2xl font-bold text-gray-900 mt-2 line-clamp-2">{{ $noticia->titulo }}</h2>
                    <p class="mt-3 text-gray-600 line-clamp-3">{{ Str::limit($noticia->contenido, 150) }}</p>
                    <a href="/noticias/{{ $noticia->id }}" class="mt-4 inline-block text-indigo-600 font-semibold hover:text-indigo-800 transition">Leer más →</a>
                </div>
            </div>
            
            @endforeach
        </div>

        {{-- PAGINACIÓN --}}
        <div class="mt-10">
            {{ $noticias->links() }}
        </div>
    </div>
    
    {{-- FOOTER (Omitido por brevedad) --}}
</body>
</html>