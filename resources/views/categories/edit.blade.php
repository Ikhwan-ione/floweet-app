<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-red-500 leading-tight">
            {{ __('Edit Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('categories.update', $category->id) }}">
                        @csrf
                        @method('PUT') {{-- PENTING: Untuk menandai ini sebagai request UPDATE --}}

                        <!-- Nama Kategori -->
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700">Nama Kategori</label>
                            {{-- Mengisi value dengan data lama atau data dari kategori yang diedit --}}
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $category->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Tipe Kategori -->
                        <div class="mt-4">
                            <label for="type" class="block font-medium text-sm text-gray-700">Tipe</label>
                            <select id="type" name="type" required class="block mt-1 w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm">
                                <option value="" disabled>-- Pilih Tipe --</option>
                                {{-- Memilih opsi yang sesuai dengan data lama atau data dari kategori --}}
                                <option value="income" @if(old('type', $category->type) == 'income') selected @endif>Pemasukan (Income)</option>
                                <option value="expense" @if(old('type', $category->type) == 'expense') selected @endif>Pengeluaran (Expense)</option>
                            </select>
                            @error('type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('categories.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-600">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>