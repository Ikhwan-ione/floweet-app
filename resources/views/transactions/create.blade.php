<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-red-500 leading-tight">
            {{ __('Tambah Transaksi Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('transactions.store') }}">
                        @csrf

                        {{-- Hidden input untuk type: expense/income --}}
                        <input type="hidden" name="type" id="transaction_type"
                               value="{{ request('type', 'expense') }}">

                        {{-- Kategori --}}
                        <div>
                            <label for="category_id" class="block font-medium text-sm text-gray-700">Kategori</label>
                            <select name="category_id" id="category_id"
                                class="block mt-1 w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm"
                                required>
                                <option value="" data-type="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                            data-type="{{ $category->type }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Section produk (tampil hanya jika tipe income) --}}
                        <div id="product-section"
                             class="hidden space-y-4 mt-4 border-t border-gray-200 pt-4">
                            <p class="text-sm font-medium text-gray-700">Detail Produk Terjual (Opsional)</p>

                            {{-- Pilih Produk --}}
                            <div>
                                <label for="product_id" class="block font-medium text-sm text-gray-700">Produk</label>
                                <select name="product_id" id="product_id"
                                    class="block mt-1 w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm">
                                    <option value="">-- Tidak ada produk --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} (Stok: {{ $product->quantity }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Jumlah Terjual --}}
                            <div>
                                <label for="quantity_sold" class="block font-medium text-sm text-gray-700">Jumlah Terjual</label>
                                <x-text-input id="quantity_sold" name="quantity_sold" type="number"
                                              class="mt-1 block w-full"
                                              :value="old('quantity_sold', 1)" />
                                <x-input-error :messages="$errors->get('quantity_sold')" class="mt-2" />
                            </div>
                        </div>

                        {{-- Jumlah Uang --}}
                        <div class="mt-4">
                            <label for="amount" class="block font-medium text-sm text-gray-700">Jumlah Uang (Rp)</label>
                            <input id="amount" type="number" name="amount" value="{{ old('amount') }}"
                                required
                                class="block mt-1 w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm"
                                placeholder="Contoh: 50000">
                            @error('amount')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mt-4">
                            <label for="description" class="block font-medium text-sm text-gray-700">Deskripsi (Opsional)</label>
                            <textarea id="description" name="description" rows="3"
                                class="block mt-1 w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tanggal --}}
                        <div class="mt-4">
                            <label for="transaction_date" class="block font-medium text-sm text-gray-700">Tanggal Transaksi</label>
                            <input id="transaction_date" type="date" name="transaction_date"
                                value="{{ old('transaction_date', date('Y-m-d')) }}" required
                                class="block mt-1 w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm" />
                            @error('transaction_date')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Aksi --}}
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('transactions.index') }}"
                               class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-600">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeInput      = document.getElementById('transaction_type');
        const categorySelect = document.getElementById('category_id');
        const productSection = document.getElementById('product-section');

        // Simpan salinan semua opsi kategori
        const allCategoryOpts = Array.from(categorySelect.options);

        // Filter kategori berdasarkan type
        function filterCategories() {
            const selectedType = typeInput.value;
            // Reset select
            categorySelect.innerHTML = '';
            // Append placeholder sekali
            const placeholder = allCategoryOpts.find(o => o.value === '');
            categorySelect.append(placeholder.cloneNode(true));
            // Append opsi kategori yang valid saja (skip placeholder)
            allCategoryOpts.forEach(opt => {
                if (opt.value !== '' && opt.dataset.type === selectedType) {
                    categorySelect.append(opt.cloneNode(true));
                }
            });
        }

        // Toggle product section hanya untuk income
        function toggleProductSection() {
            const sel = categorySelect.selectedOptions[0];
            if (sel && sel.dataset.type === 'income') {
                productSection.classList.remove('hidden');
            } else {
                productSection.classList.add('hidden');
            }
        }

        // INIT
        filterCategories();
        toggleProductSection();

        // Event saat kategori berubah
        categorySelect.addEventListener('change', function() {
            toggleProductSection();
        });
    });
    </script>
    @endpush
</x-app-layout>