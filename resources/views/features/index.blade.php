
@extends('layouts.guest')

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .tab-button.active {
            color: #EF4444;
            border-bottom-width: 2px;
            border-color: #EF4444;
        }
        .tab-content {
            transition: opacity 0.9s ease-in-out, transform 0.9s ease;
        }
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        .animate-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .animate-on-load {
            opacity: 0;
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }
        .animate-on-load.title { transform: translateY(20px); }
        .animate-on-load.subtitle { transform: translateY(20px); }
        .animate-on-load.button { transform: translateY(20px); }
        .animate-on-load.image { transform: scale(0.95); }
        .animate-on-load.is-loaded {
            opacity: 1;
            transform: none;
        }
        .feature-card {
            transition: transform 0.3s ease-out, box-shadow 0.3s ease-out;
        }
        .feature-card.is-hovering {
            transform: translateY(-15px);
            box-shadow: 
                0 20px 25px -5px rgba(239, 68, 68, 0.15), 
                0 8px 10px -6px rgba(239, 68, 68, 0.1);
        }
        .feature-card.hover-left.is-hovering {
            transform: translateY(-5px) translateX(-10px);
        }
        .feature-card.hover-right.is-hovering {
            transform: translateY(-5px) translateX(10px);
        }

    </style>

@section('content')
<div class="py-12 bg-red-50">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 animate-on-load">Ayo gunakan fitur-fitur yang kami punya</h1>
        </div>

        <div class="space-y-12 m-12">
            <!-- Fitur 1: Manage Keuangan -->
            <div class="feature-card hover-right animate-on-scroll border-4 border-red-500 bg-white px-8 py-2 rounded-2xl shadow-lg grid md:grid-cols-2 gap-8 items-center overflow-hidden">
                <div class="order-2 md:order-1 animate-on-scroll">
                    <h2 class="text-2xl font-bold text-red-500 animate-on-scroll">Manage keuangan kamu disini</h2>
                    <p class="mt-4 text-gray-600 animate-on-scroll">Catat pemasukan & pengeluaran, dapatkan laporan visual, dan kendalikan profitmu lebih baik.</p>
                    <a href="{{ route('login') }}" class="mt-6 inline-block px-8 py-3 bg-red-500 text-white font-bold rounded-lg shadow-md hover:bg-red-600 animate-on-scroll">
                        Coba fitur
                    </a>
                </div>
                <div class="order-1 md:order-2 animate-on-scroll">
                    <img src="{{ asset('images/ilustrasi-manajemen.png') }}" alt="Ilustrasi Manajemen Keuangan" 
                    class="rounded-lg w-full h-auto max-h-80 object-contain mx-auto">
                </div>
            </div>

            <!-- Fitur 2: Grafik Transaksi -->
            <div class="feature-card hover-left border-4 border-red-500 bg-white px-8 py-2 rounded-2xl shadow-lg grid md:grid-cols-2 gap-8 items-center overflow-hidden">
                <div>
                    <img src="{{ asset('images/ilustrasi-grafik.png') }}" alt="Ilustrasi Grafik Transaksi" 
                    class="rounded-lg w-full h-auto max-h-80 object-contain mx-auto">
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-red-500">Lihat grafik transaksi kamu</h2>
                    <p class="mt-4 text-gray-600">Pahami kondisi finansial bisnismu lewat grafik dan lebih mudah memantau arus uang perbulanmu.</p>
                     <a href="{{ route('login') }}" class="mt-6 inline-block px-8 py-3 bg-red-500 text-white font-bold rounded-lg shadow-md hover:bg-red-600">
                        Coba fitur
                    </a>
                </div>
            </div>

            <!-- Fitur 3: Pantau Stok -->
            <div class="feature-card hover-right animate-on-scroll border-4 border-red-500 bg-white px-8 py-2 rounded-2xl shadow-lg grid md:grid-cols-2 gap-8 items-center overflow-hidden">
                 <div class="order-2 md:order-1 animate-on-scroll">
                    <h2 class="text-2xl font-bold text-red-500 animate-on-scroll">Pantau stok kamu dengan mudah</h2>
                    <p class="mt-4 text-gray-600 animate-on-scroll">Catat stok masuk dan keluar dengan cepat dan hindari kehabisan barang.</p>
                     <a href="#" class="mt-6 inline-block px-8 py-3 bg-red-500 text-white font-bold rounded-lg shadow-md hover:bg-red-600 animate-on-scroll">
                        Coba fitur
                    </a>
                </div>
                <div class="order-1 md:order-2 animate-on-scroll">
                    <img src="{{ asset('images/ilustrasi-pantau.png') }}" alt="Ilustrasi Pantau Stok" 
                    class="rounded-lg w-full h-auto max-h-80 object-contain mx-auto">
                </div>
            </div>

        </div>
    </div>
</div>
@endsection