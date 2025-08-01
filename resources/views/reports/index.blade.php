<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
            <h2 class="font-semibold text-2xl text-red-500 leading-tight">
                {{ __('Laporan Laba Rugi') }}
            </h2>
            
            <div class="flex items-center space-x-2">
                <!-- Filter Periode Waktu -->
                <form action="{{ route('reports.index') }}" method="GET" class="flex items-center space-x-2">
                    <select name="period" id="period" class="block w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm text-sm" onchange="this.form.submit()">
                        <option value="this_month" @if($period == 'this_month') selected @endif>Bulan Ini</option>
                        <option value="last_month" @if($period == 'last_month') selected @endif>Bulan Lalu</option>
                        <option value="this_year" @if($period == 'this_year') selected @endif>Tahun Ini</option>
                        <option value="last_year" @if($period == 'last_year') selected @endif>Tahun Lalu</option>
                    </select>
                </form>
                
                <!-- ============================================= -->
                <!-- ===== TOMBOL UNDUH PDF DITAMBAHKAN DI SINI ===== -->
                <!-- ============================================= -->
                <a href="{{ route('reports.download', ['period' => $period]) }}" class="inline-flex items-center px-4 py-2 bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Unduh PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 bg-white border-b border-gray-200">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-red-600">Laporan Laba Rugi</h3>
                        <p class="text-sm text-gray-500">Periode: {{ App\Http\Controllers\ReportController::getDatesFromPeriod($period)['start']->isoFormat('D MMMM YYYY') }} - {{ App\Http\Controllers\ReportController::getDatesFromPeriod($period)['end']->isoFormat('D MMMM YYYY') }}</p>
                    </div>

                    <div class="mt-8 space-y-6">
                        <!-- Pemasukan -->
                        <div>
                            <h4 class="text-lg font-medium text-gray-800 border-b pb-2">Pemasukan</h4>
                            @forelse($incomesByCategory as $income)
                                <div class="flex justify-between items-center py-2 border-b border-dashed">
                                    <span class="text-gray-600 pl-4">{{ $income->category->name }}</span>
                                    <span class="font-medium text-gray-700">Rp {{ number_format($income->total, 0, ',', '.') }}</span>
                                </div>
                            @empty
                                <div class="py-2 text-gray-500 pl-4">Tidak ada pemasukan pada periode ini.</div>
                            @endforelse
                            <div class="flex justify-between items-center py-2 mt-2 font-bold bg-gray-50 px-2 rounded">
                                <span class="text-gray-800">Total Pemasukan</span>
                                <span class="text-green-600">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
                            </div>
                        </div>


                        <!-- Pengeluaran -->
                        <div>
                            <h4 class="text-lg font-medium text-gray-800 border-b pb-2">Pengeluaran</h4>
                            @forelse($expensesByCategory as $expense)
                                <div class="flex justify-between items-center py-2 border-b border-dashed">
                                    <span class="text-gray-600">{{ $expense->category->name }}</span>
                                    <span class="font-medium text-gray-700">Rp {{ number_format($expense->total, 0, ',', '.') }}</span>
                                </div>
                            @empty
                                <div class="py-2 text-gray-500">Tidak ada pengeluaran pada periode ini.</div>
                            @endforelse
                             <div class="flex justify-between items-center py-2 mt-2 font-bold bg-gray-50 px-2 rounded">
                                <span class="text-gray-800">Total Pengeluaran</span>
                                <span class="text-red-600">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Keuntungan Bersih -->
                        <div class="mt-6 pt-4 border-t-2 border-gray-900">
                            <div class="flex justify-between items-center text-xl font-bold">
                                <span>Keuntungan / Kerugian Bersih</span>
                                <span>
                                    @if($netProfit >= 0)
                                        <span class="text-green-600 mr-1">&#9650;</span> {{-- ▲ --}}
                                    @else
                                        <span class="text-red-600 mr-1">&#9660;</span>   {{-- ▼ --}}
                                    @endif
                                    <span class="{{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        Rp {{ number_format(abs($netProfit), 0, ',', '.') }}
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
