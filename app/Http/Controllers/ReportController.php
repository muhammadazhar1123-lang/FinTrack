<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil bulan dan tahun yang dipilih
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        // Validasi bulan dan tahun
        $validated = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $month = $validated['month'] ?? now()->month;
        $year = $validated['year'] ?? now()->year;

        // Mengambil transaksi milik pengguna pada bulan terpilih
        $transactions = Transaction::with('category')
            ->where('user_id', Auth::id())
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->orderBy('transaction_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Menghitung total pemasukan
        $totalIncome = Transaction::where('user_id', Auth::id())
            ->where('type', 'income')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('amount');

        // Menghitung total pengeluaran
        $totalExpense = Transaction::where('user_id', Auth::id())
            ->where('type', 'expense')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('amount');

        // Menghitung saldo bersih
        $balance = $totalIncome - $totalExpense;

        // Mengambil transaksi sepanjang tahun untuk grafik
        $yearTransactions = Transaction::where('user_id', Auth::id())
            ->whereYear('transaction_date', $year)
            ->get(['type', 'amount', 'transaction_date']);

        $monthlyIncome = array_fill(1, 12, 0);
        $monthlyExpense = array_fill(1, 12, 0);

        foreach ($yearTransactions as $transaction) {
            $transactionMonth = (int) $transaction->transaction_date->format('n');

            if ($transaction->type === 'income') {
                $monthlyIncome[$transactionMonth] += (float) $transaction->amount;
            } else {
                $monthlyExpense[$transactionMonth] += (float) $transaction->amount;
            }
        }

        // Nama bulan untuk grafik
        $monthNames = [
            'Januari', 'Februari', 'Maret',
            'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];

        $chartIncome = array_values($monthlyIncome);
        $chartExpense = array_values($monthlyExpense);

        return view('reports.index', compact(
            'month',
            'year',
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'monthNames',
            'chartIncome',
            'chartExpense'
        ));
    }
}
