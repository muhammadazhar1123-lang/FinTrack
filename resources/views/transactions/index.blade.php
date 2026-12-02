<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - FinTrack</title>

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

        .main-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar">
            <h3 class="fw-bold mb-4">FinTrack</h3>

            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('transactions.index') }}" class="active">Transaksi</a>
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
                    <h2 class="fw-bold">Transaksi</h2>
                    <p class="text-muted mb-0">
                        Kelola pemasukan dan pengeluaranmu.
                    </p>
                </div>

                <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                    + Tambah Transaksi
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card main-card">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal</th>
                                    <th>Nama Transaksi</th>
                                    <th>Kategori</th>
                                    <th>Jenis</th>
                                    <th>Jumlah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transactions->firstItem() + $loop->index }}</td>
                                        <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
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

                                        <td>
                                            <a href="{{ route('transactions.edit', $transaction) }}"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('transactions.destroy', $transaction) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Belum ada transaksi.
                                            Klik Tambah Transaksi untuk mulai mencatat.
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

        </main>
    </div>
</div>

</body>
</html>
