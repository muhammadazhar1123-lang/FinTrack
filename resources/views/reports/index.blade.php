<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - FinTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #f3f6fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #183B56;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: #dce6ed;
        }

        .main-content {
            padding: 30px 0;
        }

        .report-card {
            border: none;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
        }

        .report-card p {
            color: #718394;
            margin-bottom: 8px;
        }

        .report-card h3 {
            font-weight: bold;
        }

        .content-card {
            border: none;
            border-radius: 12px;
        }
    </style>
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            FinTrack
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('dashboard') }}" class="text-white text-decoration-none">
                Dashboard
            </a>

            <a href="{{ route('transactions.index') }}" class="text-white text-decoration-none">
                Transaksi
            </a>

            <a href="{{ route('categories.index') }}" class="text-white text-decoration-none">
                Kategori
            </a>

            <a href="{{ route('reports.index') }}" class="text-white text-decoration-none">
                Laporan
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container main-content">

    {{-- Judul --}}
    <div class="mb-4">
        <h2 class="fw-bold">Laporan Keuangan</h2>
        <p class="text-muted">
            Pantau pemasukan dan pengeluaran keuanganmu.
        </p>
    </div>

   
{{-- Filter Bulan dan Tahun --}}
<div class="card content-card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET"
              action="{{ route('reports.index') }}"
              class="row g-3 align-items-end">

            <div class="col-md-5">
                <label class="form-label">Pilih Bulan</label>
                <select name="month" class="form-select">
                    @foreach ($monthNames as $index => $monthName)
                        <option value="{{ $index + 1 }}"
                            {{ $month == $index + 1 ? 'selected' : '' }}>
                            {{ $monthName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label">Pilih Tahun</label>
                <select name="year" class="form-select">
                    @for ($y = now()->year; $y >= 2020; $y--)
                        <option value="{{ $y }}"
                            {{ $year == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    Tampilkan
                </button>
            </div>
        </form>

        <div class="mt-3">
            <a href="{{ route('reports.pdf', ['month' => $month, 'year' => $year]) }}"
               class="btn btn-danger">
                Download PDF
            </a>
        </div>
    </div>
</div>


    {{-- Ringkasan Keuangan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card report-card shadow-sm">
                <p>Total Pemasukan</p>
                <h3 class="text-success">
                    Rp{{ number_format($totalIncome, 0, ',', '.') }}
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card report-card shadow-sm">
                <p>Total Pengeluaran</p>
                <h3 class="text-danger">
                    Rp{{ number_format($totalExpense, 0, ',', '.') }}
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card report-card shadow-sm">
                <p>Saldo Bersih</p>
                <h3 class="{{ $balance >= 0 ? 'text-primary' : 'text-danger' }}">
                    Rp{{ number_format($balance, 0, ',', '.') }}
                </h3>
            </div>
        </div>

    </div>

    {{-- Grafik Keuangan --}}
    <div class="card content-card shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">
                Grafik Keuangan Tahun {{ $year }}
            </h5>

            <div style="height: 350px;">
                <canvas id="financeChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Riwayat Transaksi --}}
    <div class="card content-card shadow-sm">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                Riwayat Transaksi
            </h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>
                                    {{ $transactions->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $transaction->transaction_date->format('d-m-Y') }}
                                </td>

                                <td>{{ $transaction->title }}</td>

                                <td>
                                    {{ $transaction->category->name ?? '-' }}
                                </td>

                                <td>
                                    @if ($transaction->type === 'income')
                                        <span class="badge bg-success">
                                            Pemasukan
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Pengeluaran
                                        </span>
                                    @endif
                                </td>

                                <td class="fw-semibold">
                                    Rp{{ number_format($transaction->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada transaksi pada bulan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>

        </div>
    </div>

</div>

{{-- Chart.js --}}
<script>
    const monthNames = @json($monthNames);
    const incomeData = @json($chartIncome);
    const expenseData = @json($chartExpense);

    const ctx = document.getElementById('financeChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: monthNames,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: incomeData,
                    backgroundColor: '#238653',
                    borderRadius: 5
                },
                {
                    label: 'Pengeluaran',
                    data: expenseData,
                    backgroundColor: '#D94343',
                    borderRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>

</body>
</html>
