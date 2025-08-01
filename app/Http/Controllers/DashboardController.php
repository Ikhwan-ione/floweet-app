<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard awal.
     */
    public function index(Request $request)
    {
        // Mengambil data awal untuk memuat halaman
        $initialData = $this->getDashboardData($request);
        
        return view('dashboard', $initialData);
    }

    /**
     * Menyediakan data dashboard sebagai JSON untuk AJAX.
     */
    public function fetchDashboardData(Request $request): JsonResponse
    {
        $data = $this->getDashboardData($request);
        return response()->json($data);
    }

    /**
     * Fungsi inti untuk mengambil dan menghitung semua data dashboard.
     */
    private function getDashboardData(Request $request): array
    {
        $user = auth()->user();
        $period = $request->input('period', 'this_month');

        $query = Transaction::where('transactions.user_id', $user->id)
            ->join('categories', 'transactions.category_id', '=', 'categories.id');
        
        $filteredQuery = $this->applyPeriodFilter(clone $query, $period);

        $monthlyIncome = (clone $filteredQuery)->where('categories.type', 'income')->sum('transactions.amount');
        $monthlyExpense = (clone $filteredQuery)->where('categories.type', 'expense')->sum('transactions.amount');
        $monthlyProfit = $monthlyIncome - $monthlyExpense;

        // Saldo Kas (tidak terpengaruh filter periode)
        $totalIncomeAllTime = Transaction::where('transactions.user_id', $user->id)->join('categories', 'transactions.category_id', '=', 'categories.id')->where('categories.type', 'income')->sum('transactions.amount');
        $totalExpenseAllTime = Transaction::where('transactions.user_id', $user->id)->join('categories', 'transactions.category_id', '=', 'categories.id')->where('categories.type', 'expense')->sum('transactions.amount');
        $currentBalance = $totalIncomeAllTime - $totalExpenseAllTime;

        // Data Grafik (Pengeluaran per kategori terpengaruh filter)
        $expenseByCategory = $this->applyPeriodFilter(clone $query, $period)
            ->where('categories.type', 'expense')
            ->groupBy('categories.name')
            ->select('categories.name', DB::raw('sum(transactions.amount) as total'))
            ->pluck('total', 'name');

        // Data Grafik (Arus kas tidak terpengaruh filter)
        $cashFlowData = Transaction::where('transactions.user_id', $user->id)
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->where('transactions.transaction_date', '>=', now()->subMonths(5)->startOfMonth())
            ->select(DB::raw('YEAR(transactions.transaction_date) as year'), DB::raw('MONTH(transactions.transaction_date) as month'), DB::raw("SUM(CASE WHEN categories.type = 'income' THEN transactions.amount ELSE 0 END) as income"), DB::raw("SUM(CASE WHEN categories.type = 'expense' THEN transactions.amount ELSE 0 END) as expense"))
            ->groupBy('year', 'month')->orderBy('year', 'asc')->orderBy('month', 'asc')->get();

        return [
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpense' => $monthlyExpense,
            'monthlyProfit' => $monthlyProfit,
            'currentBalance' => $currentBalance,
            'expenseByCategory' => $expenseByCategory,
            'cashFlowData' => $cashFlowData,
        ];
    }

    /**
     * Menerapkan filter periode waktu ke query.
     */
    private function applyPeriodFilter($query, $period)
    {
        $now = Carbon::now();
        if ($period == 'last_month') {
            $lastMonth = $now->copy()->subMonth();
            return $query->whereMonth('transactions.transaction_date', $lastMonth->month)->whereYear('transactions.transaction_date', $lastMonth->year);
        } elseif ($period == 'this_year') {
            return $query->whereYear('transactions.transaction_date', $now->year);
        } elseif ($period == 'last_year') {
            return $query->whereYear('transactions.transaction_date', $now->copy()->subYear()->year);
        }
        // Default: this_month
        return $query->whereMonth('transactions.transaction_date', $now->month)->whereYear('transactions.transaction_date', $now->year);
    }
}