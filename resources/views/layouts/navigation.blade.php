<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            
            {{-- LADO IZQUIERDO: LOGO y LINKS --}}
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                {{-- Contenedor de los enlaces --}}
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    
                    {{-- Enlace principal (Dashboard) --}}
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @php
                        use Illuminate\Support\Facades\Auth; 
                        // En UrbanizaPro, Admin es el ID 1 (usado en AdminMiddleware)
                        $isAdmin = (Auth::check() && Auth::id() === 1);
                    @endphp

                    {{-- MÓDULOS DEL ADMINISTRADOR --}}
                    @if ($isAdmin)
    
                        {{-- Módulo Noticias --}}
                        <x-nav-link :href="route('admin.noticias.index')" :active="request()->routeIs('admin.noticias.*')">
                            {{ __('Noticias') }}
                        </x-nav-link>

                        {{-- [CORRECCIÓN 1]: ENLACE TERRENOS (Lotes) --}}
                        <x-nav-link :href="route('admin.terrenos.index')" :active="request()->routeIs('admin.terrenos.*')">
                            {{ __('Terrenos') }}
                        </x-nav-link>

                        {{-- [CORRECCIÓN 2]: ENLACE CASAS (Modelos) --}}
                        <x-nav-link :href="route('admin.casas.index')" :active="request()->routeIs('admin.casas.*')">
                            {{ __('Casas') }}
                        </x-nav-link>

                        {{-- Módulo Financiamiento --}}
                        <x-nav-link :href="route('admin.financiamiento.index')" :active="request()->routeIs('admin.financiamiento.*')">
                            {{ __('Financiamiento') }}
                        </x-nav-link>

                        {{-- Módulo Usuarios --}}
                        <x-nav-link href="/admin/usuarios" :active="request()->is('admin/usuarios*')">
                            {{ __('Usuarios') }}
                        </x-nav-link>

                    @endif
                </div>
            </div>
            
            {{-- LADO DERECHO: DROPDOWN DE PERFIL/LOGOUT --}}
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ml-1">
                                {{-- Icono de flecha --}}
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Perfil') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Cerrar Sesión') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            
            {{-- MENÚ HAMBURGUESA (Responsive) --}}
            <div class="-mr-2 flex items-center sm:hidden">
                </div>
        </div>
    </div>
</nav>