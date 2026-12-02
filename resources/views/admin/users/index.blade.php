<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Pengguna - FinTrack</title>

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
    <h4 class="fw-bold mb-4">FinTrack</h4>
    <p class="small text-white-50">ADMIN PANEL</p>

    <a href="{{ route('admin.dashboard') }}">
        Dashboard
    </a>

    <a href="{{ route('admin.users.index') }}" class="active">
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
                <h2 class="fw-bold">Pengelolaan Pengguna</h2>
                <p class="text-muted">
                    Daftar akun pengguna yang terdaftar di FinTrack.
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card content-card shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Daftar Pengguna</h5>
                        <span class="badge bg-primary">
                            Total: {{ $users->total() }} pengguna
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($users as $index => $user)
                                    <tr>
                                        <td>{{ $users->firstItem() + $index }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $user->created_at->format('d-m-Y') }}
                                        </td>
                                        <td>
                                            <form
                                                action="{{ route('admin.users.destroy', $user) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini? Semua data transaksi dan kategori miliknya juga dapat terhapus.');"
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
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Belum ada pengguna terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $users->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>

        </main>

    </div>
</div>

</body>
</html>
