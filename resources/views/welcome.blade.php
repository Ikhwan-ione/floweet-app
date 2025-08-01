@extends('layouts.guest')

@section('styles')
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
    </style>
@endsection

@section('content')  
        <!-- HERO SECTION -->
        <section class="py-20 px-6 bg-cover bg-center" style="background-image: url('{{ asset('images/banner.png') }}');">
            <div class="container mx-auto p-10 rounded-2xl">
                <div class="grid md:grid-cols-2 gap-8 items-center">
                    <div class="text-center md:text-left">
                        <h1 class="text-4xl md:text-5xl font-bold text-white leading-tight animate-on-load title">Kelola UMKM kamu lebih mudah dan otomatis secara real time</h1>
                        <p class="mt-4 text-lg text-gray-200 animate-on-load subtitle" style="transition-delay: 200ms;">Platform sederhana agar mempermudah kamu dalam mengelola keuangan dan stok barang.</p>
                        <a href="{{ route('register') }}" class="mt-8 inline-block px-10 py-4 bg-white text-red-500 font-bold rounded-lg shadow-lg hover:bg-red-50 animate-on-load button " 
                        style="transition-delay: 400ms;">Coba Sekarang</a>
                    </div>
                    <div>
                        <img src="{{ asset('images/hero.png') }}" alt="Kelola UMKM dengan Floweet" class="rounded-lg w-full h-auto animate-on-load image" style="transition-delay: 100ms;">
                    </div>
                </div>
            </div>
        </section>

        <!-- FITUR UNGGULAN SECTION -->
        <section id="fitur" class="py-20 px-6 overflow-hidden">
            <div class="container mx-auto">
                <div class="text-center">
                    <h2 class="text-3xl font-bold text-gray-800 animate-on-scroll">Fitur Mudah Untuk Menghemat</h2>
                    <p class="text-2xl font-semibold text-red-500 animate-on-scroll" style="transition-delay: 100ms;">Waktu dan Biaya</p>
                </div>
                <div class="mt-12 grid md:grid-cols-3 gap-8">
                    <div class="feature-card bg-white p-8 rounded-lg shadow-md text-center animate-on-scroll" style="transition-delay: 200ms;">
                        <img src="{{ asset('images/ikon-laporan.png') }}" alt="Ikon Laporan Keuangan" class="mx-auto mb-4 h-20 w-20">
                        <h3 class="text-xl font-bold text-red-500">Laporan Keuangan</h3>
                        <p class="mt-2 text-gray-600">Sajikan data finansial dalam grafik menarik agar mudah dipahami.</p>
                        <a href="{{ route('features.index') }}" class="mt-4 inline-block text-red-500 font-semibold">Coba fitur &rarr;</a>
                    </div>
                    <div class="feature-card bg-white p-8 rounded-lg shadow-md text-center animate-on-scroll" style="transition-delay: 300ms;">
                        <img src="{{ asset('images/ikon-barang.png') }}" alt="Ikon Stok Barang" class="mx-auto mb-4 h-20 w-20">
                        <h3 class="text-xl font-bold text-red-500">Stok Bahan Baku</h3>
                        <p class="mt-2 text-gray-600">Pantau bahan baku otomatis, kurangi stok saat penjualan.</p>
                        <a href="{{ route('features.index') }}" class="mt-4 inline-block text-red-500 font-semibold">Coba fitur &rarr;</a>
                    </div>
                    <div class="feature-card bg-white p-8 rounded-lg shadow-md text-center animate-on-scroll" style="transition-delay: 400ms;">
                        <img src="{{ asset('images/ikon-penjualan.png') }}" alt="Ikon Penjualan" class="mx-auto mb-4 h-20 w-20">
                        <h3 class="text-xl font-bold text-red-500">Catat Penjualan & Pengeluaran</h3>
                        <p class="mt-2 text-gray-600">Catat pemasukan dan pengeluaran dengan mudah.</p>
                        <a href="{{ route('features.index') }}" class="mt-4 inline-block text-red-500 font-semibold">Coba fitur &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- TANTANGAN BISNIS SECTION -->
        <section class="py-20 px-6 bg-red-50 overflow-hidden">
             <div class="container mx-auto">
                <div class="text-center">
                    <h2 class="text-3xl font-bold text-gray-800 animate-on-scroll">Tantangan yang Masih Dihadapi Sebagian Besar Bisnis Kecil</h2>
                </div>
                <div class="mt-12 grid md:grid-cols-3 gap-8">
                    <div class="bg-white p-6 rounded-lg shadow-md animate-on-scroll" style="transition-delay: 100ms;">
                        <img src="{{ asset('images/pusing.png') }}" alt="Ilustrasi Pebisnis Pusing" class="w-full h-40 object-contain rounded-t-lg mb-4">
                        <h3 class="text-lg font-bold text-red-500">Pembukuan yang tidak akurat</h3>
                        <p class="mt-2 text-sm text-gray-600">Banyak usaha kecil yang kesulitan dalam menjaga catatan keuangan yang akurat, 
                            yang menyebabkan kesalahan dalam pelaporan dan pengambilan keputusan.</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-md animate-on-scroll" style="transition-delay: 200ms;">
                        <img src="{{ asset('images/laporan.png') }}" alt="Ilustrasi Laporan Kompleks" class="w-full h-40 object-contain rounded-t-lg mb-4">
                        <h3 class="text-lg font-bold text-red-500">Pelaporan Keuangan yang Kompleks</h3>
                        <p class="mt-2 text-sm text-gray-600">Memahami dan membuat laporan keuangan bisa jadi rumit dan memakan waktu 
                            bagi pemilik usaha kecil yang tidak memiliki latar belakang keuangan.</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-md animate-on-scroll" style="transition-delay: 300ms;">
                        <img src="{{ asset('images/arus.png') }}" alt="Ilustrasi Manajemen Arus Kas" class="w-full h-40 object-contain rounded-t-lg mb-4">
                        <h3 class="text-lg font-bold text-red-500">Manajemen Arus Kas</h3>
                        <p class="mt-2 text-sm text-gray-600">Mengelola arus kas secara efektif sangat penting untuk bisnis kecil, 
                            tetapi sering kali menjadi tantangan yang signifikan karena pendapatan dan pengeluaran yang berfluktuasi.</p>
                    </div>
                </div>
                <div class="text-center mt-12 flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0 items-center justify-center animate-on-scroll" style="transition-delay: 400ms;">
                    <a href="{{ route('register') }}" class="px-8 py-3 bg-red-500 text-white font-bold rounded-lg shadow-md hover:bg-red-600">Coba gratis</a>
                    <a href="{{ route('packages.index') }}" class="px-8 py-3 bg-white text-red-500 font-bold rounded-lg border border-red-500 hover:bg-red-50">Pilih Paket</a>
                </div>
             </div>
        </section>

        <!-- SOLUSI BISNIS -->
        <section id="solusi" class="py-20 px-6 overflow-hidden">
            <div class="container mx-auto">
                 <div class="text-center">
                    <h2 class="text-3xl font-bold text-gray-800 animate-on-scroll">Pilih Jenis Bisnis Kamu & Temukan Solusi</h2>
                    <p class="text-2xl font-semibold text-red-500 animate-on-scroll" style="transition-delay: 100ms;">Khusus dari Floweet</p>
                </div>
                <div class="mt-8 animate-on-scroll" style="transition-delay: 200ms;">
                    <div class="flex justify-center border-b border-gray-200">
                        <button class="tab-button px-6 py-3 font-semibold active" data-target="#retail">Retail</button>
                        <button class="tab-button px-6 py-3 text-gray-500 font-semibold" data-target="#kuliner">Kuliner</button>
                        <button class="tab-button px-6 py-3 text-gray-500 font-semibold" data-target="#jasa">Jasa</button>
                    </div>
                    <div class="mt-8">
                        <div id="retail" class="tab-content bg-white p-8 rounded-lg shadow-lg grid md:grid-cols-2 gap-8 items-center">
                            <div>
                                <img src="{{ asset('images/retail.png') }}" alt="Toko Retail" class="rounded-lg">
                            </div>
                            <div>
                                <p class="text-sm text-red-500 font-semibold">Solusi Bisnis Retail</p>
                                <h3 class="text-2xl font-bold mt-1">Kelola bisnis retailmu dengan mudah</h3>
                                <p class="mt-2 text-gray-600">Lacak penjualan, kelola inventaris, dan pahami kinerja keuangan dengan laporan akurat.</p>
                                <a href="#" class="mt-4 inline-block px-6 py-3 bg-red-500 text-white font-bold rounded-lg hover:bg-red-600">Pilih Bisnis</a>
                            </div>
                        </div>
                        <div id="kuliner" class="tab-content hidden bg-white p-8 rounded-lg shadow-lg grid md:grid-cols-2 gap-8 items-center">
                            <div>
                                <img src="{{ asset('images/kuliner.png') }}" alt="Restoran" class="rounded-lg">
                            </div>
                            <div>
                                <p class="text-sm text-red-500 font-semibold">Solusi Bisnis Kuliner</p>
                                <h3 class="text-2xl font-bold mt-1">Optimalkan manajemen restoranmu</h3>
                                <p class="mt-2 text-gray-600">Catat resep, pantau biaya bahan, dan analisis menu terpopuler.</p>
                                <a href="#" class="mt-4 inline-block px-6 py-3 bg-red-500 text-white font-bold rounded-lg hover:bg-red-600">Pilih Bisnis</a>
                            </div>
                        </div>
                        <div id="jasa" class="tab-content hidden bg-white p-8 rounded-lg shadow-lg grid md:grid-cols-2 gap-8 items-center">
                            <div>
                                <img src="{{ asset('images/jasa.png') }}" alt="Layanan Jasa" class="rounded-lg">
                            </div>
                            <div>
                                <p class="text-sm text-red-500 font-semibold">Solusi Bisnis Jasa</p>
                                <h3 class="text-2xl font-bold mt-1">Atur proyek dan klien dengan efisien</h3>
                                <p class="mt-2 text-gray-600">Buat penawaran, lacak waktu kerja, dan kirim tagihan profesional.</p>
                                <a href="#" class="mt-4 inline-block px-6 py-3 bg-red-500 text-white font-bold rounded-lg hover:bg-red-600">Pilih Bisnis</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PAKET -->
                <div class="py-12 overflow-hidden">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        
                        <!-- Judul Section -->
                        <div class="text-center mb-16 animate-on-scroll">
                            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">Pilih Paket Terbaik untuk Bisnis Kamu</h1>
                            <p class="mt-2 max-w-2xl mx-auto text-2xl font-semibold text-red-500">
                                Maksimalkan potensi UMKMmu dengan fitur yang tepat, sesuai kebutuhan dan anggaran.
                            </p>
                        </div>

                        <!-- Wadah Kartu Paket -->
                        <div class="flex flex-col md:flex-row items-center justify-center gap-8">

                            <!-- Paket Starter -->
                            <div class="relative bg-white rounded-2xl shadow-lg p-8 w-full max-w-sm border-2 border-red-200 animate-on-scroll overflow-hidden" style="transition-delay: 100ms;">
                                <div class="relative z-10">
                                    <div class="bg-red-100 text-red-700 font-bold py-1 px-4 rounded-full inline-block">Paket Starter</div>
                                    <div class="mt-4">
                                        <span class="text-5xl font-extrabold text-gray-900">RP 0</span>
                                        <span class="text-gray-500">/ Bulan</span>
                                    </div>
                                    <p class="mt-4 text-gray-600">Untuk UMKM mikro yang baru mulai digitalisasi keuangan.</p>
                                    <ul class="mt-6 space-y-4">
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3 text-gray-700">Pencatatan transaksi dasar</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3 text-gray-700">Ringkasan laporan terbatas</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3 text-gray-700">Manajemen stok sederhana</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3 text-gray-700">Akses 1 pengguna</span></li>
                                    </ul>
                                    <a href="{{ route('register') }}" class="mt-8 block w-full text-center px-6 py-3 bg-red-500 text-white font-bold rounded-lg shadow-md hover:bg-red-600">Coba sekarang</a>
                                </div>
                                <!-- Grafis Gelombang SVG -->
                                <div class="absolute bottom-0 left-0 w-full h-40 z-0 overflow-hidden">
                                    <svg class="w-full h-full" viewBox="0 0 1440 500" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                                        <path d="M 0,500 L 0,262 C 155.32,223.88 310.64,185.75 413,180 
                                                C 515.36,174.25 564.75,200.88 665,211 
                                                C 765.25,221.13 916.36,214.75 1054,183 
                                                C 1191.64,151.25 1315.82,94.13 1440,37 
                                                L 1440,500 L 0,500 Z" 
                                            class="fill-current text-red-50">
                                        </path>
                                    </svg>
                                </div>
                            </div>

                            <!-- Paket Floweet Pro (Best Value) -->
                            <div class="best-value-card relative bg-red-500 text-white rounded-2xl shadow-2xl py-12 px-8 w-full max-w-sm animate-on-scroll overflow-hidden" style="transition-delay: 200ms;">     
                                <!-- Top ribbon / bar -->
                                <div class="absolute top-0 left-0 w-full h-10 bg-red-400 rounded-t-2xl flex items-center justify-center z-10">
                                    <span class="font-bold text-white">Best Value</span>
                                </div>
                                <div class="relative z-10">     
                                    <div class="bg-red-600 text-white font-bold py-1 px-4 rounded-full inline-block">Floweet Pro</div>
                                    <div class="mt-4"><span class="text-5xl font-extrabold">RP 15.000</span><span class="opacity-75">/ Bulan</span></div>
                                    <p class="mt-4 opacity-90">Untuk UMKM aktif dengan kebutuhan pengelolaan lebih detail.</p>
                                    <ul class="mt-6 space-y-4">
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Semua fitur Starter</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Laporan keuangan lengkap</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Rekomendasi belanja bahan</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Proyeksi pendapatan</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Ekspor laporan ke Excel/PDF</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Multi-pengguna (2-3 user)</span></li>
                                    </ul>
                                    <a href="{{ route('register') }}" class="mt-8 block w-full text-center px-6 py-3 bg-white text-red-600 font-bold rounded-lg shadow-md hover:bg-gray-100">Coba sekarang</a>
                                </div>
                                <!-- Grafis Gelombang SVG -->
                                <div class="absolute bottom-0 left-0 w-full h-40 z-0 overflow-hidden">
                                    <svg class="w-full h-full" viewBox="0 0 1440 500" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                                        <path d="M 0,500 L 0,262 C 155.32,223.88 310.64,185.75 413,180 
                                                C 515.36,174.25 564.75,200.88 665,211 
                                                C 765.25,221.13 916.36,214.75 1054,183 
                                                C 1191.64,151.25 1315.82,94.13 1440,37 
                                                L 1440,500 L 0,500 Z" 
                                            class="fill-current text-red-400">
                                        </path>
                                    </svg>
                                </div>
                            </div>

                            <!-- Paket Floweet Max -->
                            <div class="relative bg-white rounded-2xl shadow-lg p-8 w-full max-w-sm border-2 border-red-200 animate-on-scroll overflow-hidden" style="transition-delay: 300ms;">
                                <div class="relative z-10">
                                    <div class="bg-red-100 text-red-700 font-bold py-1 px-4 rounded-full inline-block">Floweet Max</div>
                                    <div class="mt-4"><span class="text-5xl font-extrabold text-gray-900">RP 45.000</span><span class="text-gray-500">/ Bulan</span></div>
                                    <p class="mt-4 text-gray-600">Untuk bisnis yang memerlukan otomasi & laporan profesional.</p>
                                    <ul class="mt-6 space-y-4">
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Semua fitur Pro</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Pengingat tagihan otomatis</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Support prioritas & training awal</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Multi-user (hingga 5 pengguna)</span></li>
                                        <li class="flex items-start"><svg class="flex-shrink-0 w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="ml-3">Support prioritas & training awal</span></li>
                                    </ul>
                                    <a href="{{ route('register') }}" class="mt-8 block w-full text-center px-6 py-3 bg-red-500 text-white font-bold rounded-lg shadow-md hover:bg-red-600">Coba sekarang</a>
                                </div>
                                <!-- Grafis Gelombang SVG -->
                                <div class="absolute bottom-0 left-0 w-full h-40 z-0 overflow-hidden">
                                    <svg class="w-full h-full" viewBox="0 0 1440 500" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                                        <path d="M 0,500 L 0,262 C 155.32,223.88 310.64,185.75 413,180 
                                                C 515.36,174.25 564.75,200.88 665,211 
                                                C 765.25,221.13 916.36,214.75 1054,183 
                                                C 1191.64,151.25 1315.82,94.13 1440,37 
                                                L 1440,500 L 0,500 Z" 
                                            class="fill-current text-red-50">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                 <!-- TESTIMONIALS SECTION -->
                <div class="mt-20 text-center">
                    <h2 class="text-3xl font-bold text-gray-800 animate-on-scroll">Kami yang Pernah Menggunakan</h2>
                    <p class="text-2xl font-semibold text-red-500 animate-on-scroll" style="transition-delay: 100ms;">kami sudah pernah mencoba bagaimana mudahnya menggunakan Floweet</p>
                </div>
                <div class="mt-12 grid md:grid-cols-3 gap-8">
                    <div class="bg-white p-8 rounded-lg shadow-md animate-on-scroll" style="transition-delay: 200ms;">
                        <div class="flex items-center mb-4">
                            <img src="https://placehold.co/50x50/cccccc/333333?text=P" alt="Foto Putin" class="w-12 h-12 rounded-full mr-4">
                            <div>
                                <p class="font-bold">Putin</p>
                                <p class="text-sm text-gray-500">Presiden</p>
                            </div>
                        </div>
                        <p class="text-gray-600 italic">"Floweet benar-benar menyelamatkan waktu saya! 
                            Sekarang saya bisa fokus jualan tanpa ribet ngurusin laporan keuangan manual."</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md animate-on-scroll" style="transition-delay: 300ms;">
                        <div class="flex items-center mb-4">
                            <img src="https://placehold.co/50x50/cccccc/333333?text=XJ" alt="Foto Xi Jin" class="w-12 h-12 rounded-full mr-4">
                            <div>
                                <p class="font-bold">Xi Jin</p>
                                <p class="text-sm text-gray-500">Presiden</p>
                            </div>
                        </div>
                        <p class="text-gray-600 italic">"Fitur dashboard-nya sangat membantu saya memantau cash flow harian. 
                            Tampilan simpel, tapi fungsinya lengkap!"</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md animate-on-scroll" style="transition-delay: 400ms;">
                        <div class="flex items-center mb-4">
                            <img src="https://placehold.co/50x50/cccccc/333333?text=A" alt="Foto Ayatollah" class="w-12 h-12 rounded-full mr-4">
                            <div>
                                <p class="font-bold">Ayatollah</p>
                                <p class="text-sm text-gray-500">Petinggi</p>
                            </div>
                        </div>
                        <p class="text-gray-600 italic">"Dulu saya bingung bikin laporan bulanan, sekarang tinggal klik saja.
                             Floweet cocok banget buat UMKM kayak usaha saya."</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- BATAS DENGAN LOGO SECTION -->
        <section class="py-10 px-6 border-t border-gray-200 bg-gradient-to-t from-white overflow-hidden">
            <div class="container mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
                <!-- Garis kiri -->
                <div class="hidden md:block flex-grow h-px bg-red-500"></div>

                <!-- Logo Floweet -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Floweet" class="w-10 h-10 rounded-full object-cover shadow-md">
                </div>

                <!-- Garis kanan -->
                <div class="hidden md:block flex-grow h-px bg-red-500"></div>
            </div>
        </section>

        <!-- KONTAK & FOOTER SECTION -->
        <section id="kontak" class="bg-red-50 py-20 px-6 overflow-hidden">
            <div class="container mx-auto grid md:grid-cols-2 gap-12 items-center animate-on-scroll">
                <div>
                    <img src="{{ asset('images/hub.png') }}" alt="Ilustrasi Kontak" class="rounded-lg">
                </div>
                <div>
                    <h2 class="text-4xl font-extrabold text-gray-800">Hubungi Kami Ya!</h2>
                    <p class="mt-2 text-gray-600">Hubungi kami untuk menanyakan hal terkait floweet, kami aktif 24 jam untuk anda.</p>
                    
                    {{-- Menampilkan pesan sukses --}}
                    @if (session('success'))
                        <div class="mt-4 p-4 bg-green-100 border border-green-200 text-green-700 rounded-md">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Form diubah action-nya --}}
                    <form action="{{ route('contact.store') }}" method="POST" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="name" id="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="email" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="pesan" class="block text-sm font-medium text-gray-700">Pesan</label>
                            <textarea name="pesan" id="pesan" rows="4" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                            @error('pesan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <button type="submit" class="w-full px-6 py-3 bg-red-500 text-white font-bold rounded-lg shadow-md hover:bg-red-600">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
@endsection