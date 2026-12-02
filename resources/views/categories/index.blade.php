<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori - FinTrack</title>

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
            <a href="{{ route('transactions.index') }}">Transaksi</a>
            <a href="{{ route('categories.index') }}" class="active">Kategori</a>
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

            <div class="mb-4">
                <h2 class="fw-bold">Kategori</h2>
                <p class="text-muted mb-0">
                    Kelola kategori pemasukan dan pengeluaranmu.
                </p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="row g-4">

                <div class="col-lg-4">
                    <div class="card main-card">
                        <div class="card-body p-4">

                            <h5 class="fw-bold mb-3">Tambah Kategori</h5>

                            <form action="{{ route('categories.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Nama Kategori</label>
                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           placeholder="Contoh: Makanan"
                                           value="{{ old('name') }}"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Jenis Kategori</label>
                                    <select name="type" class="form-select" required>
                                        <option value="">-- Pilih Jenis --</option>
                                        <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>
                                            Pemasukan
                                        </option>
                                        <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>
                                            Pengeluaran
                                        </option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    Simpan Kategori
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card main-card">
                        <div class="card-body p-4">

                            <h5 class="fw-bold mb-3">Daftar Kategori</h5>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Kategori</th>
                                            <th>Jenis</th>
                                            <th>Sumber</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($categories as $category)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $category->name }}</td>

                                                <td>
                                                    @if ($category->type === 'income')
                                                        <span class="badge bg-success">Pemasukan</span>
                                                    @else
                                                        <span class="badge bg-danger">Pengeluaran</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if ($category->is_global)
                                                        <span class="badge bg-primary">Global</span>
                                                    @else
                                                        <span class="badge bg-secondary">Pribadi</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if (!$category->is_global)
                                                        <form action="{{ route('categories.destroy', $category) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    Belum ada kategori.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

        </main>
    </div>
</div>

</body>
</html>
