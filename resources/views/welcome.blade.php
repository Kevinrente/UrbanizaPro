<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'UrbanizaPro') }} - Terrenos y Casas de Lujo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    
    {{-- BARRA DE NAVEGACIÓN PÚBLICA --}}
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" class="text-3xl font-extrabold text-indigo-700">{{ __('UrbanizaPro') }}</a>
            <div class="space-x-6 flex items-center">
                <a href="{{ route('financiamiento.public') }}" class="text-gray-700 hover:text-indigo-600 font-medium hidden sm:inline">Financiamiento</a>
                <a href="{{ route('noticias.public') }}" class="text-gray-700 hover:text-indigo-600 font-medium hidden sm:inline">Noticias</a>
                <a href="#" class="text-white bg-green-600 hover:bg-green-700 px-4 py-2 rounded-full font-bold transition duration-300 shadow-lg">{{ __('¡Contáctanos!') }}</a>
            </div>
        </div>
    </nav>
    
    <main>
        {{-- HERO SECTION: IMPACTO VISUAL --}}
        <section class="relative h-[60vh] md:h-[80vh] bg-cover bg-center" style="background-image: url('URL_DE_IMAGEN_PROFESIONAL_AQUÍ');">
            <div class="absolute inset-0 bg-black opacity-50"></div>
            <div class="relative max-w-5xl mx-auto h-full flex flex-col justify-center text-center text-white p-6">
                <h1 class="text-5xl md:text-7xl font-black mb-4 animate-fadeInUp">
                    {{ __('Tu Futuro Hogar Te Espera.') }}
                </h1>
                <p class="text-xl md:text-2xl font-light mb-8">
                    {{ __('Terrenos y Casas de Lujo con Financiamiento hasta 20 años.') }}
                </p>
                <a href="#propiedades" class="mx-auto bg-green-500 hover:bg-green-600 px-8 py-3 rounded-lg text-lg font-bold transition shadow-xl">{{ __('Ver Lotes Disponibles') }}</a>
            </div>
        </section>

        {{-- SECCIÓN DE TERRENOS Y CASAS (Requiere datos) --}}
        <section id="propiedades" class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-bold text-center text-indigo-900 mb-10">{{ __('Propiedades Destacadas') }}</h2>
                
                {{-- GRID RESPONSIVE DE PROPIEDADES --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    {{-- Aquí iría un bucle foreach que lista Terrenos y Casas --}}
                    
                    @if (empty($terrenos) && empty($casas))
                        <p class="col-span-3 text-center text-gray-500 italic">{{ __('Pronto publicaremos nuestros lotes y modelos de casa.') }}</p>
                    @endif
                    
                    {{-- Ejemplo de Tarjeta de Terreno (Responsive) --}}
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden border-t-4 border-yellow-500">
                        <img src="URL_IMAGEN_TERRENO_PLACEHOLDER" alt="Terreno" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-indigo-800">Manzana A, Lote 15</h3>
                            <p class="text-sm text-gray-600 mt-1">
                                Medidas: **{{ '250.00' }} m²** | Precio/m²: **{{ '$150.00' }}**
                            </p>
                            <div class="mt-4 flex justify-between items-center">
                                <span class="text-xl font-extrabold text-green-600">${{ '37500.00' }}</span>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">¡Último!</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        {{-- FOOTER --}}
    </main>
</body>
</html>