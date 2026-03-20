# ServisKu – Aplikasi Manajemen Servis HP

Aplikasi pencatatan & tracking servis HP berbasis Laravel dengan 2 role pengguna (Layanan & Teknisi) serta halaman publik untuk pelanggan mengecek status servis.

---

## Fitur

- 🔐 **Login** dengan 2 role: `layanan` dan `teknisi`
- 📋 **Layanan**: mendaftarkan HP masuk, melihat daftar servis, hapus data
- 🔧 **Teknisi**: melihat antrian, update status (Diterima → Proses → Selesai), catatan & biaya
- 🔍 **Tracking Publik**: pelanggan cek status via nomor tiket unik tanpa login
- 📜 **Riwayat Status**: setiap perubahan status tercatat dengan timestamp & nama teknisi
- 🎫 **Nomor Tiket Otomatis**: format `SHP{YYYYMMDD}{XXXX}`, contoh: `SHP202401010001`

---

## Instalasi

### 1. Buat proyek Laravel baru

```bash
composer create-project laravel/laravel servis-hp
cd servis-hp
```

### 2. Salin semua file dari folder ini ke proyek Laravel

Salin sesuai struktur folder:
```
app/Http/Controllers/   → AuthController, LayananController, TeknisiController, TrackingController
app/Http/Middleware/     → RoleMiddleware
app/Models/              → User, ServisHp, RiwayatStatus
bootstrap/               → app.php
database/migrations/     → semua file migrasi
database/seeders/        → DatabaseSeeder
resources/views/         → semua folder & file blade
routes/                  → web.php
```

### 3. Konfigurasi `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=servis_hp
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat database

```sql
CREATE DATABASE servis_hp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Jalankan migrasi & seeder

```bash
php artisan migrate --seed
```

### 6. Jalankan server

```bash
php artisan serve
```

Buka: `http://localhost:8000`

---

## Akun Default (dari Seeder)

| Role    | Email                  | Password |
|---------|------------------------|----------|
| Layanan | layanan@servis.com     | password |
| Teknisi | teknisi@servis.com     | password |

---

## Alur Penggunaan

```
[Pelanggan datang]
       ↓
[Login sebagai LAYANAN]
  → Klik "Daftarkan HP"
  → Isi form (nama, HP, merk, keluhan)
  → Submit → Nomor Tiket dibuat otomatis
       ↓
[Login sebagai TEKNISI]
  → Lihat daftar antrian
  → Klik tombol "▶ Proses" saat mulai mengerjakan
  → Klik "✓ Selesai" saat selesai + isi biaya
       ↓
[Pelanggan buka /tracking]
  → Masukkan nomor tiket
  → Lihat status & riwayat lengkap
```

---

## Struktur Database

### Tabel `users`
| Kolom    | Tipe     | Keterangan         |
|----------|----------|--------------------|
| id       | bigint   | Primary key        |
| name     | string   | Nama pengguna      |
| email    | string   | Email unik         |
| password | string   | Hash password      |
| role     | enum     | `layanan`/`teknisi`|

### Tabel `servis_hp`
| Kolom             | Tipe     | Keterangan                  |
|-------------------|----------|-----------------------------|
| nomor_tiket       | string   | Unik, untuk tracking publik |
| nama_pelanggan    | string   |                             |
| no_hp_pelanggan   | string   |                             |
| merk_hp           | string   |                             |
| model_hp          | string   |                             |
| warna_hp          | string   | Nullable                    |
| keluhan           | text     |                             |
| catatan_teknisi   | text     | Nullable                    |
| status            | enum     | diterima/proses/selesai     |
| estimasi_biaya    | decimal  | Nullable                    |
| biaya_final       | decimal  | Nullable                    |
| user_layanan_id   | FK       | Staff yang mendaftarkan     |
| user_teknisi_id   | FK       | Teknisi yang menangani      |
| tanggal_masuk     | timestamp|                             |
| tanggal_selesai   | timestamp| Nullable                    |

### Tabel `riwayat_status`
| Kolom         | Tipe   | Keterangan               |
|---------------|--------|--------------------------|
| servis_hp_id  | FK     | Relasi ke servis_hp      |
| status        | enum   | diterima/proses/selesai  |
| keterangan    | text   | Catatan perubahan status |
| user_id       | FK     | Siapa yang update        |

---

## URL Penting

| URL                  | Keterangan                    |
|----------------------|-------------------------------|
| `/`                  | Redirect ke halaman tracking  |
| `/tracking`          | Cek status servis (publik)    |
| `/login`             | Halaman login                 |
| `/layanan`           | Dashboard staff layanan       |
| `/layanan/tambah`    | Form daftarkan HP baru        |
| `/teknisi`           | Dashboard teknisi             |
