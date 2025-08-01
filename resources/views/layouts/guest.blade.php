<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Floweet') }} - Solusi Manajemen UMKM</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @yield('styles')
</head>
<body class="antialiased bg-gray-50 text-gray-800">
    <!-- Header Publik -->
    <header x-data="{ open: false }" class="bg-white shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2">
                        <img src="{{ asset('images/logo.png') }}" alt="" class="w-8 h-8 rounded-full object-cover">
                        <span class="text-xl font-bold text-gray-800">FLOWEET</span>
                    </a>
                </div>

                <!-- Navigasi Desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-red-500">Beranda</a>
                    <a href="{{ route('features.index') }}" class="text-gray-600 hover:text-red-500">Fitur</a>
                    <a href="/#solusi" class="text-gray-600 hover:text-red-500">Solusi Bisnis</a>
                    <a href="{{ route('packages.index') }}" class="text-gray-600 hover:text-red-500">Paket</a>
                    <a href="/#kontak" class="text-gray-600 hover:text-red-500">Kontak kami</a>
                </div>

                <!-- Tombol Otentikasi Desktop -->
                <div class="hidden md:flex items-center">
                    @auth
                        <div class="ml-3 relative">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center px-4 py-2 border border-red-500 text-sm font-semibold rounded-md text-red-500 bg-white hover:bg-red-50 focus:outline-none transition duration-150 ease-in-out">
                                        <div>{{ Auth::user()->name }}</div>
                                        <div class="ml-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link :href="route('dashboard')">
                                        {{ __('Dasbor') }}
                                    </x-dropdown-link>
                                    <x-dropdown-link :href="route('profile.edit')">
                                        {{ __('Profil') }}
                                    </x-dropdown-link>
                                    <form method="POST" action="{{ route('logout') }}">@csrf
                                        <x-dropdown-link :href="route('logout')" 
                                                onclick="event.preventDefault(); this.closest('form').submit();">
                                            {{ __('Keluar') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-2 bg-red-500 text-white rounded-md hover:bg-red-600">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 px-6 py-2 text-red-500 border border-red-500 rounded-md hover:bg-red-50 hover:text-red-600">Daftar</a>
                        @endif
                    @endauth
                </div>

                <!-- Tombol Hamburger Mobile -->
                <div class="md:hidden flex items-center">
                    <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-red-500 bg-white hover:bg-red-50 focus:outline-none transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Menu Navigasi Mobile -->
        <div 
            x-show="open" 
            @click.away="open = false" 
            x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 transform -translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0"
            x-transition:leave="transition ease-in duration-650"
            x-transition:leave-start="opacity-100 transform translate-y-0"
            x-transition:leave-end="opacity-0 transform -translate-y-2"
            class="md:hidden bg-white shadow-sm"
        >
            <div class="pt-2 pb-3 space-y-1 sm:px-3">
                <x-responsive-nav-link :href="url('/')" :active="request()->is('/')">
                    {{ __('Beranda') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('features.index')" :active="request()->routeIs('features.index')">
                    {{ __('Fitur') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="url('/#solusi')" :active="request()->is('/*#solusi')">
                    {{ __('Solusi Bisnis') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('packages.index')" :active="request()->routeIs('packages.index')">
                    {{ __('Paket') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="url('/#kontak')" :active="request()->is('/*#kontak')">
                    {{ __('Kontak Kami') }}
                </x-responsive-nav-link>
            </div>
            
            <!-- Tombol Otentikasi Mobile -->
            <div class="pt-4 pb-3 border-t border-gray-200">
                <div>
                    @auth
                        <div class="px-4">
                            <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                            <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                        </div>
                        <div class="mt-3 space-y-1">
                            <x-dropdown-link :href="route('dashboard')">
                                {{ __('Dashboard') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profil') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Keluar') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    @else
                        <div class="space-y-2 px-5">
                            <a 
                                href="{{ route('login') }}" 
                                class="block w-full text-center px-6 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition"
                            >
                                Masuk</a>

                            @if (Route::has('register'))
                                <a 
                                    href="{{ route('register') }}" 
                                    class="block w-full text-center px-6 py-2 border border-red-500 text-red-500 rounded-md hover:bg-red-50 hover:text-red-600 transition"
                                >
                                    Daftar</a>
                            @endif
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Konten Halaman akan dimasukkan di sini -->
    <main>
        @yield('content')
    </main>

    <!-- Footer Publik -->
    <footer class="bg-red-600 py-8">
        <div class="container mx-auto text-center text-white">
            <p>&copy; {{ date('Y') }} Floweet. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>