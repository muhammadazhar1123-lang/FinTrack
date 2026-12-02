<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan FinTrack</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #263746;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #183b56;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #183b56;
            margin-bottom: 5px;
        }

        .summary {
            width: 100%;
            margin-bottom: 25px;
        }

        .summary td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        .income {
            color: #198754;
        }

        .expense {
            color: #dc3545;
        }

        .balance {
            color: #183b56;
        }

        table.transactions {
            width: 100%;
            border-collapse: collapse;
        }

        .transactions th,
        .transactions td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .transactions th {
            background: #183b56;
            color: white;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #718394;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>FinTrack</h1>
        <p>Laporan Keuangan Bulanan</p>
        <strong>Periode: {{ $monthName }} {{ $year }}</strong>
        <p>Nama Pengguna: {{ Auth::user()->name }}</p>
    </div>

    <h3>Ringkasan Keuangan</h3>

    <table class="summary">
        <tr>
            <td>
                <strong>Total Pemasukan</strong>
                <h3 class="income">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </h3>
            </td>
            <td>
                <strong>Total Pengeluaran</strong>
                <h3 class="expense">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </h3>
            </td>
            <td>
                <strong>Saldo Bersih</strong>
                <h3 class="balance">
                    Rp {{ number_format($balance, 0, ',', '.') }}
                </h3>
            </td>
        </tr>
    </table>

    <h3>Rincian Transaksi</h3>

    <table class="transactions">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Nama Transaksi</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        {{ $transaction->transaction_date->format('d/m/Y') }}
                    </td>
                    <td>{{ $transaction->title }}</td>
                    <td>{{ $transaction->category->name }}</td>
                    <td>
                        {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </td>
                    <td>
                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak melalui aplikasi FinTrack
    </div>

</body>
</html>
