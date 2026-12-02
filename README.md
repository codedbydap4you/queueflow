# QueueFlow — Aplikasi Antrian Online Sederhana

QueueFlow adalah aplikasi antrian pasien rumah sakit berbasis **Laravel 12** yang memiliki halaman pemantauan publik (diperbarui otomatis setiap 2 detik menggunakan JavaScript Fetch API) serta dashboard admin terautentikasi untuk memanggil antrian berikutnya (**NEXT**) maupun kembali ke antrian sebelumnya (**PREVIOUS**).

## Teknologi yang Digunakan

- **PHP 8** (8.2)
- **Laravel 12**
- **MySQL** (`queueflow_db`, engine InnoDB)
- **Blade Template**, **HTML**, **CSS**, dan **JavaScript (Fetch API)**

## Struktur Database & Alasan Desain

Aplikasi menggunakan dua tabel utama:

### 1. Tabel `admins`
| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | BigInt (Primary Key) | Identitas unik setiap admin |
| `name` | String | Nama petugas/admin |
| `email` | String (Unique) | Email unik untuk login admin |
| `password` | String | Password terenkripsi (hashing Laravel) |
| `timestamps` | Timestamp | Waktu pembuatan & pembaruan data |

**Alasan desain:**
- Memisahkan tabel `admins` membuat autentikasi petugas lebih jelas dan fokus pada peran pengelola antrian.
- Kolom `email` dibuat `unique` agar tidak terjadi duplikasi akun saat login.
- Kolom `password` menyimpan hash dari `Hash::make()` sehingga kredensial aman.

### 2. Tabel `queues`
| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | BigInt (Primary Key) | Identitas dan urutan dasar antrian |
| `queue_number` | String(20) (Unique) | Nomor antrian pasien (mis. `A-001`) |
| `patient_name` | String | Nama pasien |
| `status` | Enum (`waiting`, `called`, `passed`) | Status antrian saat ini (default: `waiting`) |
| `admin_id` | Foreign Key nullable -> `admins.id` | Admin yang memproses pemanggilan antrian |
| `timestamps` | Timestamp | Waktu pembuatan & pembaruan data |

**Alasan desain:**
- **Relasi One-to-Many (`admins` 1 : N `queues`)**: Satu admin dapat mengoperasikan banyak antrian (`Admin::hasMany(Queue::class)` dan `Queue::belongsTo(Admin::class)`).
- **`admin_id` dibuat `nullable` dengan `nullOnDelete()`**: Antrian baru yang masih berstatus `waiting` belum tentu sudah ditangani oleh admin mana pun, sehingga `admin_id` boleh bernilai `NULL`. Jika data admin dihapus di masa depan, riwayat antrian pasien tidak ikut terhapus.
- **`status` menggunakan tipe `enum('waiting', 'called', 'passed')`**: Membatasi nilai status hanya pada tiga kondisi valid sehingga konsistensi data tetap terjaga.
- **`queue_number` dibuat `unique`**: Mencegah duplikasi nomor antrian dalam daftar.
- **Engine InnoDB**: Mendukung foreign key constraint serta transaksi database (`DB::transaction` + `lockForUpdate`) untuk memastikan maksimal hanya ada satu antrian berstatus `called`.

## Daftar Route Utama

| Method | URL | Akses | Fungsi |
| --- | --- | --- | --- |
| `GET` | `/` | Publik | Halaman utama tampilan antrian pasien |
| `GET` | `/queues/status` | Publik | Endpoint JSON untuk polling otomatis setiap 2 detik |
| `GET` | `/admin/login` | Guest | Halaman login admin |
| `POST` | `/admin/login` | Guest | Proses autentikasi admin |
| `GET` | `/admin/dashboard` | Auth | Dashboard admin (nomor aktif, daftar antrian, NEXT/PREVIOUS) |
| `POST` | `/admin/queues/next` | Auth | Memanggil antrian `waiting` berikutnya |
| `POST` | `/admin/queues/previous` | Auth | Mengembalikan panggilan ke antrian `passed` sebelumnya |
| `POST` | `/admin/logout` | Auth | Logout admin |

## Akun Admin Awal (Seeder)

- **Email:** `admin@queueflow.test`
- **Password:** `password123`

## Cara Menjalankan Aplikasi

1. Pastikan layanan MySQL berjalan dan database `queueflow_db` sudah tersedia. Jika belum ada, buat melalui SQL:
   ```sql
   CREATE DATABASE IF NOT EXISTS queueflow_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Pastikan konfigurasi `.env` mengarah ke MySQL (`DB_CONNECTION=mysql`, `DB_DATABASE=queueflow_db`).
3. Jalankan migrasi dan seeder (jika belum):
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
4. Jalankan server pengembangan Laravel:
   ```bash
   php artisan serve
   ```
5. Buka di browser:
   - Halaman Publik: `http://127.0.0.1:8000`
   - Login Admin: `http://127.0.0.1:8000/admin/login`

## Pengujian

Jalankan seluruh pengujian fitur dan unit:

```bash
php artisan test
```
