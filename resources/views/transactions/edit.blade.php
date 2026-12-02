<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - FinTrack</title>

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

                    <h3 class="fw-bold mb-1">Edit Transaksi</h3>
                    <p class="text-muted mb-4">
                        Perbarui informasi transaksi kamu.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Transaksi</label>
                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   value="{{ old('title', $transaction->title) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Transaksi</label>
                            <select name="type" id="type" class="form-select" required>
                                <option value="income"
                                    {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>
                                    Pemasukan
                                </option>
                                <option value="expense"
                                    {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>
                                    Pengeluaran
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $transaction->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah (Rp)</label>
                            <input type="number"
                                   name="amount"
                                   class="form-control"
                                   min="1"
                                   step="0.01"
                                   value="{{ old('amount', $transaction->amount) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Transaksi</label>
                            <input type="date"
                                   name="transaction_date"
                                   class="form-control"
                                   value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Keterangan</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="3">{{ old('description', $transaction->description) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('transactions.index') }}"
                               class="btn btn-light border">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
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
