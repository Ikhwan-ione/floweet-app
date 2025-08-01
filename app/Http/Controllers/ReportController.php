<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan Anda sudah mengimpor ini

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'this_month');
        $reportData = $this->getReportData($period);

        return view('reports.index', array_merge($reportData, ['period' => $period]));
    }

    public function downloadPDF(Request $request)
    {
        $period = $request->input('period', 'this_month');
        $reportData = $this->getReportData($period);
        $dates = self::getDatesFromPeriod($period);

        $dataForPdf = array_merge($reportData, [
            'period' => $period,
            'dates' => $dates,
            'user' => auth()->user()
        ]);
        
        // SOLUSI DEFINTIF UNTUK ERROR PDF
        $pdf = Pdf::loadView('reports.pdf', $dataForPdf)
                ->setOption(['chroot' => public_path(), 'isRemoteEnabled' => true]);
                
        return $pdf->download('laporan-laba-rugi-' . $period . '-' . now()->format('Y-m-d') . '.pdf');
    }

    private function getReportData($period): array
    {
        $dates = self::getDatesFromPeriod($period);
        $query = Transaction::where('user_id', auth()->id())
            ->whereBetween('transaction_date', [$dates['start'], $dates['end']]);

        $totalIncome = (clone $query)->whereHas('category', fn($q) => $q->where('type', 'income'))->sum('amount');
        $totalExpense = (clone $query)->whereHas('category', fn($q) => $q->where('type', 'expense'))->sum('amount');
        $netProfit = $totalIncome - $totalExpense;

        // Mengambil rincian PEMASUKAN per kategori
        $incomesByCategory = (clone $query)
            ->whereHas('category', fn($q) => $q->where('type', 'income'))
            ->with('category:id,name')
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->get();

        // Mengambil rincian PENGELUARAN per kategori
        $expensesByCategory = (clone $query)
            ->whereHas('category', fn($q) => $q->where('type', 'expense'))
            ->with('category:id,name')
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->get();
        
        // Mengirimkan semua data, termasuk data pemasukan yang baru
        return compact('totalIncome', 'totalExpense', 'netProfit', 'incomesByCategory', 'expensesByCategory');
    }

    public static function getDatesFromPeriod($period)
    {
        $now = Carbon::now();
        if ($period == 'last_month') {
            $start = $now->copy()->subMonth()->startOfMonth();
            $end = $now->copy()->subMonth()->endOfMonth();
        } elseif ($period == 'this_year') {
            $start = $now->copy()->startOfYear();
            $end = $now->copy()->endOfYear();
        } elseif ($period == 'last_year') {
            $start = $now->copy()->subYear()->startOfYear();
            $end = $now->copy()->subYear()->endOfYear();
        } else { // Default: this_month
            $start = $now->copy()->startOfMonth();
            $end = $now->copy()->endOfMonth();
        }
        return ['start' => $start, 'end' => $end];
    }
}