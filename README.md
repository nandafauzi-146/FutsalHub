<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-09 pukul 12 53 00" src="https://github.com/user-attachments/assets/d779b0f5-c9ec-4eef-9a8d-7259bb32b639" /># FutsalHub

FutsalHub adalah aplikasi booking lapangan futsal berbasis **CodeIgniter 4**. Aplikasi mendukung login dan registrasi, katalog lapangan, pemesanan slot, riwayat booking, pembatalan, pengelolaan lapangan dan jenis permukaan oleh admin, jadwal, notifikasi booking baru, serta pembatalan pending kedaluwarsa melalui CLI.

## Teknologi

- PHP 8.2+
- CodeIgniter 4.7
- MySQL/MariaDB
- HTML, CSS, dan JavaScript
- PHPUnit

## Persyaratan

- PHP 8.2 atau lebih baru
- Ekstensi `intl`, `mbstring`, `mysqli`, `json`, dan `mysqlnd`
- Composer
- MySQL/MariaDB, misalnya melalui XAMPP
- Browser modern

## Instalasi

Masuk ke folder proyek:

```bash
cd /Users/mac/Desktop/futsal
```

Instal dependency PHP:

```bash
composer install
```

Buat database MySQL bernama `futsal_booking` dengan collation `utf8mb4_unicode_ci`.

Jika belum memiliki `.env`, salin file contoh:

```bash
cp env .env
php spark key:generate
```

Konfigurasi database pada `.env`:

```env
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = 127.0.0.1
database.default.database = futsal_booking
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Pastikan service MySQL berjalan, lalu jalankan migrasi tambahan:

```bash
php spark migrate
php spark migrate:status
```

Tabel `field_types` dibuat oleh migrasi dan berisi jenis permukaan yang sudah dipakai lapangan beserta jenis yang ditambahkan admin. Tracking migrasi CI4 memakai tabel terpisah `ci4_migrations` agar tidak bertabrakan dengan tabel `migrations` lama.

## Menjalankan Server

```bash
php spark serve --host 127.0.0.1 --port 8080
```

Buka:

```text
http://127.0.0.1:8080
```

Untuk port lain:

```bash
php spark serve --host 127.0.0.1 --port 8081
```

## Akun Demo

| Peran | Email | Password |
| --- | --- | --- |
| Admin | `admin@futsal.test` | `admin123` |
| User | `budi@mail.com` | `budi123` |

Akun registrasi baru otomatis memiliki peran `user`. Password disimpan sebagai hash bcrypt.

## Fitur Pengguna

- Registrasi akun dan validasi data.
- Login, logout, dan pembatasan halaman berdasarkan session serta peran.
- Melihat lapangan aktif.
- Mencari lapangan berdasarkan nama atau deskripsi.
- Memfilter lapangan berdasarkan jenis permukaan.
- Memilih tanggal dan rentang jam.
- Melihat slot yang sudah terisi.
- Membuat booking berstatus `pending`.
- Menghitung total harga dari durasi dan harga lapangan di server.
- Melihat riwayat booking milik akun sendiri.
- Membatalkan booking milik sendiri yang masih berstatus `pending`.
- Mencegah bentrok jadwal pada lapangan dan tanggal yang sama.

## Fitur Admin

- Dashboard berisi total lapangan, jumlah pengguna, booking pending, pendapatan terkonfirmasi, dan booking terbaru.
- CRUD lapangan: tambah, lihat daftar, edit, dan hapus.
- Mengubah nama, jenis permukaan, harga per jam, deskripsi, dan status aktif lapangan.
- Mengelola jenis permukaan dari tombol **Kelola jenis permukaan** pada halaman Data Lapangan.
- Jenis permukaan dapat ditambah, diedit, dan dihapus melalui popup.
- Jenis yang masih dipakai lapangan tidak dapat dihapus.
- Mengubah nama jenis memperbarui lapangan yang memakai jenis tersebut.
- Melihat jadwal bulanan dan slot harian per lapangan.
- Melihat daftar booking, filter status/tanggal/pencarian, detail, edit jadwal, ubah status, dan hapus booking.
- Mengonfirmasi atau membatalkan booking.
- Mencegah jadwal bertabrakan saat mengaktifkan atau memindahkan booking.
- Menerima badge jumlah booking pending dan notifikasi in-app. Pemeriksaan dilakukan setiap 12 detik.

## Halaman Utama

| URL | Peran | Keterangan |
| --- | --- | --- |
| `/login` | Tamu | Login |
| `/register` | Tamu | Registrasi user |
| `/lapangan` | User | Katalog lapangan |
| `/booking/{fieldId}/create` | User | Pilih jadwal booking |
| `/riwayat` | User | Riwayat booking |
| `/admin` | Admin | Dashboard |
| `/admin/fields` | Admin | CRUD lapangan dan popup jenis permukaan |
| `/admin/schedule` | Admin | Kalender jadwal lapangan |
| `/admin/bookings` | Admin | Pengelolaan booking |

## Alur Booking

1. User login atau registrasi.
2. User memilih lapangan aktif.
3. User memilih tanggal dan rentang jam.
4. Sistem memeriksa jadwal bentrok pada lapangan dan tanggal yang sama.
5. Booking disimpan sebagai `pending` beserta `total_price`.
6. Admin menerima notifikasi in-app dan dapat mengubah status.
7. Booking `confirmed` dihitung sebagai pendapatan dashboard.
8. Booking `cancelled` tidak lagi menutup slot.

Status yang tersedia:

- `pending`: menunggu konfirmasi admin.
- `confirmed`: booking sudah dikonfirmasi.
- `cancelled`: booking dibatalkan dan slot kembali tersedia.

## Harga Lapangan

Harga disimpan sebagai integer rupiah per jam pada kolom `price_per_hour`.

Contoh:

```text
300000 berarti Rp 300.000 per jam
```

Input menerima angka integer positif tanpa titik atau koma. Input browser menggunakan `step="1"`, sehingga angka seperti `300000` valid.

## Pembatalan Booking lewat CLI

Batas default adalah 24 jam:

```bash
php spark booking:cancel-expired
```

Mengubah batas waktu:

```bash
php spark booking:cancel-expired --hours=48
```

Mode dry-run tanpa mengubah data:

```bash
php spark booking:cancel-expired --hours=24 --dry-run
```

Perintah hanya membatalkan booking berstatus `pending` yang `created_at`-nya lebih lama dari batas waktu yang ditentukan.

Contoh cron setiap jam:

```cron
0 * * * * cd /Users/mac/Desktop/futsal && php spark booking:cancel-expired >> writable/logs/booking-cleanup.log 2>&1
```

## Database

Tabel utama:

- `users`
- `fields`
- `field_types`
- `bookings`

Perintah migrasi:

```bash
php spark migrate
php spark migrate:status
php spark migrate:rollback
```

Database testing tidak boleh menunjuk ke database aplikasi yang berisi data asli.

## Struktur Proyek

```text
app/
├── Commands/          Command CLI
├── Controllers/       Controller user dan autentikasi
├── Controllers/Admin/ Controller dashboard dan pengelolaan admin
├── Models/            Model database
├── Views/             Template halaman aplikasi
├── Filters/           Filter autentikasi dan admin
├── Config/Routes.php  Definisi rute
Database/Migrations/   Migrasi tambahan
public/assets/         CSS dan JavaScript
tests/                 PHPUnit test
writable/              cache, log, session, dan upload
```

## Validasi dan Keamanan

- Validasi dijalankan di server menggunakan CodeIgniter Validation.
- Pesan error ditampilkan pada form dan flash toast.
- Form POST dilindungi CSRF.
- Password disimpan dengan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Filter `auth` dan `guest` membatasi halaman berdasarkan session.
- Filter `admin` membatasi fitur admin.
- User hanya dapat membatalkan booking miliknya sendiri.
- Pengecekan bentrok mempertimbangkan status aktif dan rentang waktu.
- Perubahan data sensitif dijalankan menggunakan transaksi MySQL bila diperlukan.

## Pengujian

Menjalankan tes unit kesehatan:

```bash
vendor/bin/phpunit tests/unit/HealthTest.php
```

Menjalankan seluruh suite:

```bash
vendor/bin/phpunit
```

Suite penuh dapat bergantung pada konfigurasi database testing. Jangan arahkan database testing ke database aplikasi yang berisi data asli.

## Troubleshooting

### Port sudah digunakan

```bash
php spark serve --host 127.0.0.1 --port 8081
```

### Database tidak tersambung

Periksa:

- Service MySQL/MariaDB aktif.
- Nama database adalah `futsal_booking`.
- Username dan password `.env` benar.
- Port database adalah `3306`.

Setelah mengubah `.env`, jalankan ulang aplikasi.

### Migrasi tidak dikenali

```bash
php spark migrate:status
php spark migrate
```

### Harga lapangan tidak valid

Masukkan nilai integer positif tanpa format titik atau koma, contohnya `300000`.

### DOKUMENTASI

### LOGIN & DAFTAR

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-09 pukul 12 52 12" src="https://github.com/user-attachments/assets/121d5695-f8a5-4279-a83e-317fa774ae5d" />

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-09 pukul 12 52 26" src="https://github.com/user-attachments/assets/8354e11d-7787-4c65-a438-8aa6f09cc649" />


### PELANGGAN

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-09 pukul 12 53 47" src="https://github.com/user-attachments/assets/9cefaaa0-d22b-4a05-94a1-82e8d639fa19" />

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-09 pukul 12 54 03" src="https://github.com/user-attachments/assets/a09ca79e-3b39-4494-a390-31c94b156a75" />


### ADMIN

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-09 pukul 12 51 07" src="https://github.com/user-attachments/assets/1f09bd44-5d92-4d42-9f0b-4b0937636bf4" />

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-09 pukul 12 51 24" src="https://github.com/user-attachments/assets/e96099f7-dcb2-422d-94e6-9ae04f854fb1" />

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-09 pukul 12 51 37" src="https://github.com/user-attachments/assets/c1e0e193-4ff3-4766-8f99-857356a8adb4" />

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-09 pukul 12 51 53" src="https://github.com/user-attachments/assets/5963bdbb-a418-4e31-8e5a-4b8f046f745a" />




