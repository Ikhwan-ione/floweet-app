<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Laba Rugi - {{ now()->format('Y-m-d') }}</title>
    <style>
        /* CSS sederhana yang kompatibel dengan dompdf */
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #d32f2f; /* Warna merah tema Anda */
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .report-table th, .report-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .report-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .total-row td {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .profit {
            color: #2e7d32; /* Hijau */
        }
        .loss {
            color: #c62828; /* Merah tua */
        }
        .footer {
            position: fixed;
            bottom: -30px; /* Disesuaikan agar tidak terlalu bawah */
            left: 0;
            right: 0;
            height: 50px;
            text-align: center;
            font-size: 10px;
            color: #888;
        }
        .footer-note {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #888;
            line-height: 1.2;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Laporan Laba Rugi</h1>
            <p>Periode: {{ $dates['start']->isoFormat('D MMMM YYYY') }} - {{ $dates['end']->isoFormat('D MMMM YYYY') }}</p>
        </div>

        <h3 class="section-title">Pemasukan</h3>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($incomesByCategory as $income)
                    <tr>
                        <td>{{ $income->category->name }}</td>
                        <td class="text-right">Rp {{ number_format($income->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">Tidak ada data pemasukan pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td>Total Pemasukan</td>
                    <td class="text-right">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <h3 class="section-title">Pengeluaran</h3>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expensesByCategory as $expense)
                    <tr>
                        <td>{{ $expense->category->name }}</td>
                        <td class="text-right">Rp {{ number_format($expense->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">Tidak ada data pengeluaran pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td>Total Pengeluaran</td>
                    <td class="text-right">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <p style="margin-top:30px; margin-bottom:10px; font-size:12px; color:#555">
            Pada periode <strong>{{ $dates['start']->isoFormat('D MMMM YYYY') }}</strong> hingga 
            <strong>{{ $dates['end']->isoFormat('D MMMM YYYY') }}</strong>, Floweet mencatat:
        </p>

        <h3 class="section-title">Ringkasan</h3>
        <table class="report-table">
            <tbody>
                {{-- Total Pemasukan --}}
                <tr class="total-row">
                    <td>Total Pemasukan</td>
                    <td class="text-right">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
                </tr>
                {{-- Total Pengeluaran --}}
                <tr class="total-row">
                    <td>Total Pengeluaran</td>
                    <td class="text-right">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
                </tr>
                {{-- Keuntungan / Kerugian Bersih --}}
                <tr class="total-row {{ $netProfit >= 0 ? 'profit' : 'loss' }}">
                    <td>Keuntungan / Kerugian Bersih</td>
                    <td class="text-right">
                        {!! $netProfit >= 0 ? '<span style="color:#2e7d32;">&#9650;</span>' 
                                           : '<span style="color:#c62828;">&#9660;</span>' !!}
                        Rp {{ number_format(abs($netProfit), 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>  
    </div>

    <div class="footer-note">
        Laporan ini dibuat secara otomatis oleh Floweet pada tanggal {{ \Carbon\Carbon::now('Asia/Jakarta')->isoFormat('D MMMM YYYY, HH:mm:ss') }} WIB.
    </div>
    
    <script type="text/php">
    if (isset($pdf)) {
        $font = $fontMetrics->get_font('DejaVu Sans', 'normal');
        $size = 10;
        $y = $pdf->get_height() - 35;
        $x = ($pdf->get_width() / 2) - 50;
        $text = "Halaman " . $PAGE_NUM . " dari " . $PAGE_COUNT;
        $pdf->page_text($x, $y, $text, $font, $size, array(0,0,0));
    }
    </script>
</body>
</html>