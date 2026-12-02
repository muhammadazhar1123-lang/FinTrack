<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - FinTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .form-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <a href="{{ route('transactions.index') }}" class="text-decoration-none">
                    &larr; Kembali ke Transaksi
                </a>
            </div>

            <div class="card form-card">
                <div class="card-body p-4">

                    <h3 class="fw-bold mb-1">Tambah Transaksi</h3>
                    <p class="text-muted mb-4">
                        Masukkan informasi pemasukan atau pengeluaran.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('transactions.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Transaksi</label>
                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   placeholder="Contoh: Gaji bulanan"
                                   value="{{ old('title') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Transaksi</label>
                            <select name="type" id="type" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>
                                    Pemasukan
                                </option>
                                <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>
                                    Pengeluaran
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                        ({{ $category->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">
                                Pilih kategori yang sesuai dengan jenis transaksi.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah (Rp)</label>
                            <input type="number"
                                   name="amount"
                                   class="form-control"
                                   placeholder="Contoh: 500000"
                                   min="1"
                                   step="0.01"
                                   value="{{ old('amount') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Transaksi</label>
                            <input type="date"
                                   name="transaction_date"
                                   class="form-control"
                                   value="{{ old('transaction_date', date('Y-m-d')) }}"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Keterangan (Opsional)</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Tambahkan keterangan transaksi...">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('transactions.index') }}"
                               class="btn btn-light border">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Transaksi
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
