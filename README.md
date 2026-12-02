# FinTrack – Aplikasi Manajemen Keuangan Pribadi

FinTrack adalah aplikasi berbasis web yang digunakan untuk membantu pengguna mencatat, mengelola, dan memantau pemasukan serta pengeluaran keuangan pribadi.

Aplikasi ini dikembangkan menggunakan Laravel dan MySQL dengan sistem autentikasi serta pembagian hak akses antara Admin dan User.

## Fitur Utama

### 1. Autentikasi
- Registrasi akun pengguna.
- Login dan logout.
- Pembagian hak akses Admin dan User.

### 2. Dashboard User
- Menampilkan ringkasan pemasukan.
- Menampilkan ringkasan pengeluaran.
- Menampilkan saldo.
- Menampilkan informasi transaksi keuangan.

### 3. Manajemen Transaksi
- Menambahkan transaksi pemasukan.
- Menambahkan transaksi pengeluaran.
- Mengubah data transaksi.
- Menghapus transaksi.
- Melihat riwayat transaksi pribadi.

### 4. Manajemen Kategori
- Mengelola kategori pemasukan dan pengeluaran pribadi.
- Menggunakan kategori global yang disediakan Admin.
- Menghapus kategori yang tidak digunakan.

### 5. Laporan Keuangan
- Menampilkan laporan berdasarkan bulan dan tahun.
- Menghitung total pemasukan dan pengeluaran.
- Menampilkan saldo berdasarkan periode.
- Menampilkan grafik pemasukan dan pengeluaran.
- Mengunduh laporan keuangan dalam format PDF.

### 6. Dashboard Admin
- Melihat ringkasan data seluruh pengguna.
- Melihat jumlah kategori dan transaksi.
- Melihat total pemasukan dan pengeluaran seluruh pengguna.

### 7. Manajemen Admin
- Melihat daftar pengguna.
- Menghapus akun pengguna.
- Mengelola kategori global.
- Melihat seluruh transaksi pengguna.

## Teknologi yang Digunakan

- **Backend:** PHP dan Laravel 13
- **Database:** MySQL
- **Frontend:** HTML, CSS, Bootstrap 5, dan Blade Template
- **Grafik:** Chart.js
- **Ekspor PDF:** Dompdf
- **Version Control:** Git dan GitHub

## Hak Akses Pengguna

| Fitur | Admin | User |
|---|:---:|:---:|
| Dashboard | ✓ | ✓ |
| Mengelola pengguna | ✓ | - |
| Mengelola kategori global | ✓ | - |
| Melihat seluruh transaksi | ✓ | - |
| Mengelola transaksi pribadi | - | ✓ |
| Mengelola kategori pribadi | - | ✓ |
| Melihat laporan pribadi | - | ✓ |
| Ekspor laporan PDF | - | ✓ |

## Instalasi dan Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/muhammadazhar1123-lang/FinTrack.git
```

Masuk ke direktori project:

```bash
cd FinTrack
```

### 2. Install Dependency

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buat database MySQL dengan nama:

```text
fintrack
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fintrack
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### 6. Jalankan Migration

```bash
php artisan migrate
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Pengaturan Akun Admin

Akun yang terdaftar melalui halaman registrasi secara default memiliki role User.

Untuk memberikan hak akses Admin, jalankan perintah berikut melalui Laravel Tinker:

```bash
php artisan tinker
```

Kemudian jalankan:

```php
App\Models\User::where('email', 'email_admin@example.com')
    ->update(['role' => 'admin']);
```

Ganti `email_admin@example.com` dengan alamat email akun yang ingin dijadikan Admin.

## Catatan

- Pastikan MySQL sudah berjalan sebelum menjalankan aplikasi.
- File `.env` berisi konfigurasi lokal dan tidak boleh diunggah ke repository publik.
- Pastikan dependency sudah terpasang sebelum menjalankan aplikasi.

## Repository

GitHub: https://github.com/muhammadazhar1123-lang/FinTrack.git

---

**FinTrack – Personal Finance Management Application**