<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-red-500 leading-tight">
            {{ __('Edit Produk: ') }} {{ $product->name }}
        </h2>
    </x-slot>

    {{-- Menggunakan Alpine.js untuk state management modal --}}
    <div x-data="{ openModal: false }" class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-200 text-green-700 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Kartu untuk Penambahan Stok -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500">Stok Saat Ini</p>
                        <p class="text-2xl font-bold">{{ $product->quantity }} <span class="text-base font-normal">unit</span></p>
                    </div>
                    <button @click="openModal = true" class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600">
                        + Tambah Stok
                    </button>
                </div>
            </div>

            <!-- Kartu untuk Edit Detail Produk -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Detail Produk</h3>
                    <form method="POST" action="{{ route('products.update', $product->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4">
                            <!-- Nama & SKU -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block font-medium text-sm text-gray-700">Nama Produk</label>
                                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $product->name)" required />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                                <div>
                                    <label for="sku" class="block font-medium text-sm text-gray-700">SKU (Opsional)</label>
                                    <x-text-input id="sku" name="sku" type="text" class="mt-1 block w-full" :value="old('sku', $product->sku)" />
                                    <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                                </div>
                            </div>
                            <!-- Harga Pokok -->
                            <div>
                                <label for="price" class="block font-medium text-sm text-gray-700">Harga Pokok (Beli) per Unit</label>
                                <x-text-input id="price" name="price" type="number" class="mt-1 block w-full" :value="old('price', $product->price)" required />
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>
                            <!-- Deskripsi -->
                            <div>
                                <label for="description" class="block font-medium text-sm text-gray-700">Deskripsi (Opsional)</label>
                                <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm">{{ old('description', $product->description) }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>
                            <div class="flex justify-end">
                                <a href="{{ route('products.index') }}" class="text-sm px-4 py-2 text-gray-600 hover:text-gray-900 mr-4">Kembali</a>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-600">Simpan Detail</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal/Pop-up untuk Tambah Stok -->
        <div 
            x-show="openModal" 
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
            style="display: none;"
        >
            <div @click.away="openModal = false" class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
                <h3 class="text-lg font-bold mb-4">Tambah Stok untuk {{ $product->name }}</h3>
                <form action="{{ route('products.addStock', $product->id) }}" method="POST">
                    @csrf
                    <div>
                        <label for="quantity_added" class="block font-medium text-sm text-gray-700">Jumlah Stok yang Ditambahkan</label>
                        <x-text-input id="quantity_added" name="quantity_added" type="number" class="mt-1 block w-full" min="1" required />
                        @if ($errors->has('quantity_added'))
                           <p class="text-red-500 text-xs mt-1">{{ $errors->first('quantity_added') }}</p>
                        @endif
                        <p class="text-xs text-gray-500 mt-1">Biaya pembelian akan otomatis tercatat sebagai pengeluaran.</p>
                    </div>
                    <div class="mt-4 flex justify-end space-x-2">
                        <button type="button" @click="openModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">Simpan Stok</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
