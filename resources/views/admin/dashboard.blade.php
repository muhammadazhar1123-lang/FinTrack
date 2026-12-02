<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FinTrack</title>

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

        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
        }

        .stat-card h3 {
            font-weight: bold;
            color: #183B56;
        }

        .stat-card p {
            color: #718394;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar">
            <h4 class="fw-bold mb-4">FinTrack</h4>
            <p class="small text-white-50">ADMIN PANEL</p>

            <a href="{{ route('admin.dashboard') }}" class="active">
                Dashboard
            </a>
<a href="{{ route('admin.users.index') }}">
    Pengguna
</a>

<a href="{{ route('admin.categories.index') }}">
    Kategori
</a>

<a href="{{ route('admin.transactions.index') }}">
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

        <main class="col-md-10 main-content">

            <div class="mb-4">
                <h2 class="fw-bold">Dashboard Admin</h2>
                <p class="text-muted">
                    Selamat datang, {{ auth()->user()->name }}!
                    Berikut ringkasan data FinTrack.
                </p>
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="card stat-card shadow-sm">
                        <p>Total Pengguna</p>
                        <h3>{{ $totalUsers }}</h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stat-card shadow-sm">
                        <p>Total Kategori</p>
                        <h3>{{ $totalCategories }}</h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stat-card shadow-sm">
                        <p>Total Transaksi</p>
                        <h3>{{ $totalTransactions }}</h3>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card stat-card shadow-sm">
                        <p>Total Pemasukan Seluruh Pengguna</p>
                        <h3 class="text-success">
                            Rp {{ number_format($totalIncome, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card stat-card shadow-sm">
                        <p>Total Pengeluaran Seluruh Pengguna</p>
                        <h3 class="text-danger">
                            Rp {{ number_format($totalExpense, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>

            </div>

        </main>

    </div>
</div>

</body>
</html>
