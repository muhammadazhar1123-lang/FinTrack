<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportPdfController extends Controller
{
    public function download(Request $request)
    {
        // Mengambil dan memvalidasi bulan serta tahun
        $validated = $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
        ]);

        $month = $validated['month'];
        $year = $validated['year'];

        // Mengambil transaksi milik pengguna
        $transactions = Transaction::with('category')
            ->where('user_id', Auth::id())
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->orderBy('transaction_date', 'asc')
            ->get();

        // Menghitung pemasukan
        $totalIncome = $transactions
            ->where('type', 'income')
            ->sum('amount');

        // Menghitung pengeluaran
        $totalExpense = $transactions
            ->where('type', 'expense')
            ->sum('amount');

        // Menghitung saldo bersih
        $balance = $totalIncome - $totalExpense;

        // Nama bulan
        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $monthName = $monthNames[$month];

        // Membuat PDF
        $pdf = Pdf::loadView('reports.pdf', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'monthName',
            'year'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download(
            'Laporan-FinTrack-' . $monthName . '-' . $year . '.pdf'
        );
    }
}
