<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planes de Financiamiento - UrbanizaPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
    
    {{-- BARRA DE NAVEGACIÓN (Omitida por brevedad) --}}

    <div class="bg-indigo-600 text-white py-16">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="text-4xl lg:text-5xl font-extrabold mb-4">{{ __('Opciones de Crédito y Financiamiento') }}</h1>
            <p class="text-lg opacity-80">{{ __('Haga realidad su inversión con nuestros planes transparentes y flexibles.') }}</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        
        {{-- SECCIÓN DE CALCULADORA (El generador de interés) --}}
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Calculadora de Cuotas Estimadas</h2>
        
        <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-2xl border-t-4 border-green-500">
            <p class="text-sm text-gray-600 mb-4">Ingrese un monto estimado del terreno para ver su cuota mensual.</p>
            
            <form>
                <div class="mb-4">
                    <label for="monto" class="block text-sm font-medium text-gray-700">Monto del Terreno ($)</label>
                    <input type="number" id="monto" value="50000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                
                <div class="mb-6">
                    <label for="plazo" class="block text-sm font-medium text-gray-700">Plazo (Meses)</label>
                    <input type="range" id="plazo" min="12" max="240" value="120" class="mt-1 block w-full">
                    <p class="text-center text-indigo-600 font-bold mt-2">Plazo Seleccionado: <span id="plazoValor">120</span> meses</p>
                </div>
                
                <div class="p-4 bg-green-50 border border-green-200 rounded-lg text-center">
                    <p class="text-sm font-medium text-green-800">Cuota Mensual Estimada</p>
                    <p class="text-4xl font-extrabold text-green-900 mt-1">$450.00</p>
                </div>
            </form>
        </div>
        
        {{-- SECCIÓN DE PLANES DISPONIBLES --}}
        <h2 class="text-3xl font-bold text-gray-800 mt-16 mb-6 text-center">Nuestros Planes de Financiamiento</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Iterar sobre $planes (Controlador FinanciamientoController@indexPublic) --}}
            @forelse ($planes as $plan)
                <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-yellow-500">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $plan->nombre_plan }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ Str::limit($plan->descripcion, 100) }}</p>
                    
                    <div class="mt-4 border-t pt-4">
                        <p class="text-lg font-medium text-gray-700">Tasa de Interés: <span class="font-bold text-red-600">{{ $plan->tasa_interes }}%</span></p>
                        <p class="text-lg font-medium text-gray-700">Plazo Máximo: <span class="font-bold text-indigo-600">{{ $plan->plazo_maximo_meses }} meses</span></p>
                        <p class="text-sm text-gray-500 mt-2">Monto mínimo: ${{ number_format($plan->monto_minimo, 2) }}</p>
                    </div>
                </div>
            @empty
                <p class="col-span-3 text-center text-gray-500">{{ __('No hay planes de financiamiento activos en este momento.') }}</p>
            @endforelse
        </div>

    </div>
    
    {{-- FOOTER (Omitido por brevedad) --}}
    
    {{-- Aquí iría la capa de JavaScript (Alpine.js o vanilla) para hacer la calculadora funcional --}}
</body>
</html>