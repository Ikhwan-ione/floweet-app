@extends('layouts.guest')

@section('styles')
<style>
    .best-value-card {
        transform: scale(1.05);
        z-index: 10;
    }
    @media (max-width: 768px) {
        .best-value-card {
            transform: scale(1);
        }
    }
</style>
@endsection

@section('content')
<div class="py-12 bg-red-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Judul Section -->
        <div class="text-center mb-16 animate-on-scroll">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">Pilih Paket Terbaik untuk Bisnis Kamu</h1>
            <p class="mt-4 max-w-2xl mx-auto text-lg text-gray-600">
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
@endsection
