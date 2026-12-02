<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Transaksi - FinTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #183B56;
            color: white;
            padding: 25px 18px;
        }

        .sidebar a {
            display: block;
            color: #dce6ed;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #315c78;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .content-card {
            border: none;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        {{-- Sidebar --}}
        <aside class="col-md-2 sidebar">
            <h4 class="fw-bold mb-4">FinTrack</h4>
            <p class="small text-white-50">ADMIN PANEL</p>

            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('admin.users.index') }}">
                Pengguna
            </a>

            <a href="{{ route('admin.categories.index') }}">
                Kategori
            </a>

            <a href="{{ route('admin.transactions.index') }}" class="active">
                Transaksi
            </a>

            <hr class="border-light">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light w-100" type="submit">
                    Logout
                </button>
            </form>
        </aside>

        {{-- Konten Utama --}}
        <main class="col-md-10 main-content">

            <div class="mb-4">
                <h2 class="fw-bold">Semua Transaksi</h2>
                <p class="text-muted">
                    Daftar seluruh transaksi pengguna FinTrack.
                </p>
            </div>

            {{-- Pencarian dan Filter --}}
            <div class="card content-card shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET"
                          action="{{ route('admin.transactions.index') }}"
                          class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Cari Transaksi</label>
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Judul transaksi atau nama pengguna..."
                                   value="{{ request('search') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Jenis Transaksi</label>
                            <select name="type" class="form-select">
                                <option value="">Semua Jenis</option>

                                <option value="income"
                                    {{ request('type') == 'income' ? 'selected' : '' }}>
                                    Pemasukan
                                </option>

                                <option value="expense"
                                    {{ request('type') == 'expense' ? 'selected' : '' }}>
                                    Pengeluaran
                                </option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                Cari
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            {{-- Tabel Transaksi --}}
            <div class="card content-card shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Pengguna</th>
                                    <th>Judul Transaksi</th>
                                    <th>Kategori</th>
                                    <th>Jenis</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($transactions as $transaction)
                                    <tr>
                                        <td>
                                            {{ $transactions->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            {{ $transaction->user->name ?? 'Pengguna dihapus' }}
                                        </td>

                                        <td>
                                            {{ $transaction->title }}
                                        </td>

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

                                        <td>
                                            {{ $transaction->transaction_date->format('d-m-Y') }}
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7"
                                            class="text-center text-muted py-4">
                                            Belum ada transaksi ditemukan.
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
