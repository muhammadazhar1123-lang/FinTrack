<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FinTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #183b56;
            color: white;
            padding: 25px 20px;
        }

        .sidebar a {
            display: block;
            color: #dce6ed;
            text-decoration: none;
            padding: 12px;
            margin-top: 8px;
            border-radius: 8px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #315b78;
            color: white;
        }

        .content {
            padding: 30px;
        }

        .summary-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .amount {
            font-size: 25px;
            font-weight: bold;
        }

        .income { color: #198754; }
        .expense { color: #dc3545; }
        .balance { color: #183b56; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar">
            <h3 class="fw-bold mb-4">FinTrack</h3>

             <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
             <a href="{{ route('transactions.index') }}">Transaksi</a>
             <a href="{{ route('categories.index') }}">Kategori</a>
             <a href="{{ route('reports.index') }}">Laporan</a>
             <hr class="border-light">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    Logout
                </button>
            </form>
        </aside>

        <main class="col-md-10 content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">Dashboard</h2>
                    <p class="text-muted mb-0">
                        Selamat datang, {{ Auth::user()->name }}!
                    </p>
                </div>
                <span class="badge bg-primary fs-6">User</span>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="card summary-card">
                        <div class="card-body">
                            <p class="text-muted mb-2">Total Pemasukan</p>
                            <div class="amount income">
                                Rp {{ number_format($totalIncome, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card summary-card">
                        <div class="card-body">
                            <p class="text-muted mb-2">Total Pengeluaran</p>
                            <div class="amount expense">
                                Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card summary-card">
                        <div class="card-body">
                            <p class="text-muted mb-2">Saldo Saat Ini</p>
                            <div class="amount balance">
                                Rp {{ number_format($balance, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card summary-card">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Transaksi Terakhir</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nama Transaksi</th>
                                    <th>Kategori</th>
                                    <th>Jenis</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($recentTransactions as $transaction)
                                    <tr>
                                        <td>
                                            {{ $transaction->transaction_date->format('d/m/Y') }}
                                        </td>
                                        <td>{{ $transaction->title }}</td>
                                        <td>{{ $transaction->category->name }}</td>
                                        <td>
                                            @if ($transaction->type === 'income')
                                                <span class="badge bg-success">Pemasukan</span>
                                            @else
                                                <span class="badge bg-danger">Pengeluaran</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">
                                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Belum ada transaksi. Data transaksi akan muncul di sini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>
