<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-red-500 leading-tight">
                {{ __('Dashboard') }}
            </h2>

            <div class="flex items-center space-x-4">
                <!-- TOMBOL AKSI CEPAT -->
                <div class="hidden sm:flex items-center space-x-2">
                    <a href="{{ route('transactions.create', ['type' => 'income']) }}" class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600">
                        + Pemasukan
                    </a>
                    <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="inline-flex items-center px-4 py-2 bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-600">
                        + Pengeluaran
                    </a>
                </div>

                <!-- Filter Periode Waktu -->
                <div>
                    <select name="period" id="period" class="block w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm text-sm">
                        <option value="this_month">Bulan Ini</option>
                        <option value="last_month">Bulan Lalu</option>
                        <option value="this_year">Tahun Ini</option>
                        <option value="last_year">Tahun Lalu</option>
                    </select>
                </div>
            </div>
        </div>
    </x-slot>

    @php
        function translatePeriod($period) {
            $translations = [
                'this_month' => 'Bulan Ini',
                'last_month' => 'Bulan Lalu',
                'this_year' => 'Tahun Ini',
                'last_year' => 'Tahun Lalu',
            ];
            return $translations[$period] ?? 'Bulan Ini';
        }
        $periodText = translatePeriod(request('period', 'this_month'));
    @endphp

    <div class="py-12">
        <div id="dashboard-content" class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Kartu Informasi Agregat -->
            <div id="summary-cards" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Saldo Kas Terkini -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-500">Saldo Kas Terkini</h3>
                    <p id="currentBalance" class="mt-1 text-3xl font-semibold text-blue-600" data-value="{{ $currentBalance }}">Rp 0</p>
                </div>
                <!-- Total Pemasukan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-500">Pemasukan <span class=" text-red-500 font-semibold ">({{ $periodText }})</span></h3>
                    <p id="monthlyIncome" class="mt-1 text-3xl font-semibold text-green-600" data-value="{{ $monthlyIncome }}">Rp 0</p>
                </div>
                <!-- Total Pengeluaran -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-500">Pengeluaran <span class=" text-red-500 font-semibold ">({{ $periodText }})</span></h3>
                    <p id="monthlyExpense" class="mt-1 text-3xl font-semibold text-red-600" data-value="{{ $monthlyExpense }}">Rp 0</p>
                </div>
                <!-- Laba / Rugi Bersih -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-500">Laba/Rugi <span class=" text-red-500 font-semibold ">({{ $periodText }})</span></h3>
                    <p id="monthlyProfit" class="mt-1 text-3xl font-semibold {{ $monthlyProfit >= 0 ? 'text-gray-900' : 'text-red-600' }}" data-value="{{ $monthlyProfit }}">Rp 0</p>
                </div>
            </div>

            <!-- Wadah untuk Grafik -->
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                <!-- Grafik Pengeluaran per Kategori -->
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Pengeluaran per Kategori <span class=" text-red-500 font-semibold ">({{ $periodText }})</span></h3>
                    <div class="relative h-64 md:h-80">
                        <canvas id="expenseByCategoryChart"></canvas>
                        <div id="expenseChartEmptyState" class="hidden absolute inset-0 flex flex-col justify-center items-center text-center text-red-500">
                            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                            <p class="mt-2 text-sm">Belum ada data pengeluaran pada periode ini.</p>
                            <p class="text-xs">Mulai catat transaksi pengeluaranmu!</p>
                        </div>
                    </div>
                </div>
                <!-- Grafik Tren Arus Kas -->
                <div class="lg:col-span-3 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Tren Arus Kas <span class="text-red-500 font-semibold">(6 Bulan Terakhir)</span></h3>
                    <div class="relative h-64 md:h-80">
                        <canvas id="cashFlowChart"></canvas>
                        <div id="cashFlowChartEmptyState" class="hidden absolute inset-0 flex flex-col justify-center items-center text-center text-red-500">
                            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <p class="mt-2 text-sm">Grafik akan muncul setelah ada transaksi.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Script untuk Chart.js diletakkan di bagian akhir --}}
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let expenseChart, cashFlowChart;
            const periodSelector = document.getElementById('period');
            const expenseCanvas = document.getElementById('expenseByCategoryChart');
            const expenseEmptyState = document.getElementById('expenseChartEmptyState');
            const cashFlowCanvas = document.getElementById('cashFlowChart');
            const cashFlowEmptyState = document.getElementById('cashFlowChartEmptyState');
            
            function formatCurrency(number) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
            }

            function animateValue(element, start, end, duration) {
                let startTimestamp = null;
                const step = (timestamp) => {
                    if (!startTimestamp) startTimestamp = timestamp;
                    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                    const currentValue = Math.floor(progress * (end - start) + start);
                    element.innerHTML = formatCurrency(currentValue);
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    } else {
                        element.innerHTML = formatCurrency(end); // Pastikan nilai akhir tepat
                    }
                };
                window.requestAnimationFrame(step);
            }

            function updateDashboardUI(data) {
                const incomeEl = document.getElementById('monthlyIncome'), expenseEl = document.getElementById('monthlyExpense'), profitEl = document.getElementById('monthlyProfit');
                
                // Animasikan angka-angka
                animateValue(incomeEl, parseFloat(incomeEl.dataset.value) || 0, data.monthlyIncome, 1000);
                animateValue(expenseEl, parseFloat(expenseEl.dataset.value) || 0, data.monthlyExpense, 1000);
                animateValue(profitEl, parseFloat(profitEl.dataset.value) || 0, data.monthlyProfit, 1000);

                // Simpan nilai baru ke data-attribute
                incomeEl.dataset.value = data.monthlyIncome;
                expenseEl.dataset.value = data.monthlyExpense;
                profitEl.dataset.value = data.monthlyProfit;

                profitEl.className = `mt-1 text-3xl font-semibold ${data.monthlyProfit >= 0 ? 'text-gray-900' : 'text-red-600'}`;
                
                const periodText = periodSelector.options[periodSelector.selectedIndex].text;
                document.querySelectorAll('.period-label').forEach(label => {
                    label.textContent = `(${periodText.toUpperCase()})`;
                });
                
                updateExpenseChart(data.expenseByCategory);
            }

            function updateExpenseChart(expenseData) {
                if (Object.keys(expenseData).length > 0) {
                    expenseCanvas.style.display = 'block';
                    expenseEmptyState.style.display = 'none';
                    if (expenseChart) expenseChart.destroy();
                    expenseChart = new Chart(expenseCanvas.getContext('2d'), {
                        type: 'pie', data: { labels: Object.keys(expenseData), datasets: [{ data: Object.values(expenseData), backgroundColor: ['#EF4444', '#3B82F6', '#F59E0B', '#10B981', '#8B5CF6', '#EC4899'] }] },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
                         });
                } else {
                    expenseCanvas.style.display = 'none';
                    expenseEmptyState.style.display = 'flex';
                }
            }

            function initCashFlowChart(cashFlowData) {
                if (cashFlowData.length > 0) {
                    cashFlowCanvas.style.display = 'block';
                    cashFlowEmptyState.style.display = 'none';
                    if (cashFlowChart) cashFlowChart.destroy();
                    cashFlowChart = new Chart(cashFlowCanvas.getContext('2d'), {
                        type: 'bar', data: { labels: cashFlowData.map(d => new Date(d.year, d.month - 1).toLocaleString('id-ID', { month: 'long', year: '2-digit' })), datasets: [{ label: 'Pemasukan', data: cashFlowData.map(d => d.income), backgroundColor: 'rgba(16, 185, 129, 0.6)' }, { label: 'Pengeluaran', data: cashFlowData.map(d => d.expense), backgroundColor: 'rgba(239, 68, 68, 0.6)' }] },
                        options: { scales: { y: { beginAtZero: true } }, responsive: true, maintainAspectRatio: false }
                        });
                } else {
                    cashFlowCanvas.style.display = 'none';
                    cashFlowEmptyState.style.display = 'flex';
                }
            }

            // Inisialisasi awal
            updateExpenseChart(@json($expenseByCategory));
            initCashFlowChart(@json($cashFlowData));

            function initialLoad() {
                const cards = [
                    { id: 'currentBalance', value: {{ $currentBalance }} },
                    { id: 'monthlyIncome', value: {{ $monthlyIncome }} },
                    { id: 'monthlyExpense', value: {{ $monthlyExpense }} },
                    { id: 'monthlyProfit', value: {{ $monthlyProfit }} }
                ];
                cards.forEach(card => {
                    const el = document.getElementById(card.id);
                    if(el) animateValue(el, 0, card.value, 1500);
                });

                document.getElementById('monthlyProfit').className = `mt-1 text-3xl font-semibold {{ $monthlyProfit >= 0 ? 'text-gray-900' : 'text-red-600' }}`;

                updateExpenseChart(@json($expenseByCategory));
                initCashFlowChart(@json($cashFlowData));
            }
            initialLoad();

            // Event listener untuk dropdown
            periodSelector.addEventListener('change', function() {
                const selectedPeriod = this.value;
                const dashboardContent = document.getElementById('dashboard-content');
                dashboardContent.style.opacity = '0.5'; // Tampilkan loading

                fetch(`{{ route('dashboard.data') }}?period=${selectedPeriod}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        updateDashboardUI(data);
                        dashboardContent.style.opacity = '1'; // Sembunyikan loading
                    })
                    .catch(error => {
                        console.error('Error fetching dashboard data:', error);
                        dashboardContent.style.opacity = '1';
                    });
            });
        });
    </script>
    @endpush
</x-app-layout>