<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Global - FinTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #183B56;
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

       <aside class="col-md-2 sidebar">
    <h4 class="fw-bold text-white mb-4">FinTrack</h4>
    <p class="small text-white-50">ADMIN PANEL</p>

    <a href="{{ route('admin.dashboard') }}">
        Dashboard
    </a>

    <a href="{{ route('admin.users.index') }}">
        Pengguna
    </a>

    <a href="{{ route('admin.categories.index') }}" class="active">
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
                <h2 class="fw-bold">Kategori Global</h2>
                <p class="text-muted">
                    Kelola kategori yang dapat digunakan oleh seluruh pengguna FinTrack.
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="row g-4">

                <div class="col-lg-4">
                    <div class="card content-card shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Tambah Kategori</h5>

                            <form action="{{ route('admin.categories.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Nama Kategori</label>
                                    <input
                                        type="text"
                                        name="name"
                                        class="form-control"
                                        value="{{ old('name') }}"
                                        placeholder="Contoh: Makanan"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Jenis Kategori</label>
                                    <select name="type" class="form-select" required>
                                        <option value="">Pilih jenis</option>
                                        <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>
                                            Pemasukan
                                        </option>
                                        <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>
                                            Pengeluaran
                                        </option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    Tambah Kategori
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card content-card shadow-sm">
                        <div class="card-body">

                            <h5 class="fw-bold mb-3">Daftar Kategori Global</h5>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Kategori</th>
                                            <th>Jenis</th>
                                            <th>Sumber</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($categories as $index => $category)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $category->name }}</td>
                                                <td>
                                                    @if($category->type === 'income')
                                                        <span class="badge bg-success">Pemasukan</span>
                                                    @else
                                                        <span class="badge bg-danger">Pengeluaran</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">Global</span>
                                                </td>
                                                <td>
                                                    <form
                                                        action="{{ route('admin.categories.destroy', $category) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                                    >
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
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    Belum ada kategori global.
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
