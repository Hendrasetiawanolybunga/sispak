# Instruksi Penggunaan Sistem Pakar

## 1. Menjalankan Migrasi Database

Untuk membuat struktur database yang diperlukan, jalankan perintah berikut di terminal:

```bash
php artisan migrate
```

Perintah ini akan menjalankan semua file migrasi yang telah dibuat, termasuk:
- Penambahan kolom `role` pada tabel `users`
- Pembuatan tabel `gejala`
- Pembuatan tabel `penyakit`
- Pembuatan tabel pivot `gejala_penyakit`
- Pembuatan tabel `pasien`

## 2. Membuat User Admin

Untuk membuat user dengan role admin, ikuti langkah-langkah berikut:

1. Masuk ke terminal dan jalankan perintah:

```bash
php artisan tinker
```

2. Di dalam tinker, jalankan perintah berikut:

```php
use App\Models\User;
User::create([
    'name' => 'Admin Sistem',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'role' => 'admin'
]);
```

3. Keluar dari tinker dengan mengetik:

```bash
exit
```

## 3. Membuat User Pakar

Untuk membuat user dengan role pakar, ikuti langkah-langkah berikut:

1. Masuk ke terminal dan jalankan perintah:

```bash
php artisan tinker
```

2. Di dalam tinker, jalankan perintah berikut:

```php
use App\Models\User;
User::create([
    'name' => 'Pakar Sistem',
    'email' => 'pakar@example.com',
    'password' => bcrypt('password'),
    'role' => 'pakar'
]);
```

3. Keluar dari tinker dengan mengetik:

```bash
exit
```

## 4. Mengakses Sistem

Setelah migrasi dan pembuatan user selesai, Anda dapat mengakses sistem melalui browser dengan URL:

```
http://localhost:8000/login
```

Gunakan kredensial berikut untuk login:
- Email: `admin@example.com` atau `pakar@example.com`
- Password: `password`

## 5. Fitur Sistem

Sistem ini menyediakan fitur:
- Manajemen Gejala: Menambah, mengedit, dan menghapus gejala
- Manajemen Penyakit: Menambah, mengedit, dan menghapus penyakit
- Manajemen Rule: Mengatur hubungan antara gejala dan penyakit dengan bobot CF