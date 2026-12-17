<div align="center">

# FutsalHub

### Aplikasi Booking Lapangan Futsal yang Cepat, Rapi, dan Anti Bentrok

Pesan lapangan, kelola jadwal, dan pantau pendapatan dalam satu aplikasi web.

<br>

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![PHPUnit](https://img.shields.io/badge/PHPUnit-Testing-3C9CD7?style=for-the-badge&logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-2ea44f?style=for-the-badge)

<br>

[Fitur](#fitur-utama) |
[Tampilan](#tampilan-aplikasi) |
[Instalasi](#instalasi) |
[Alur Booking](#alur-booking) |
[Database](#database) |
[Keamanan](#keamanan) |
[Troubleshooting](#troubleshooting)

</div>

---

## Tentang Proyek

**FutsalHub** adalah aplikasi booking lapangan futsal berbasis **CodeIgniter 4**. Aplikasi ini mendukung login dan registrasi, katalog lapangan, pemesanan slot, riwayat booking, pembatalan, pengelolaan lapangan dan jenis permukaan oleh admin, jadwal, notifikasi booking baru, serta pembatalan pending kedaluwarsa melalui CLI.

Memesan lapangan lewat chat atau telepon sering menimbulkan **jadwal ganda**, pesanan yang sulit dilacak, dan tidak adanya rekap pendapatan.

| Masalah | Solusi FutsalHub |
|---|---|
| Jadwal bentrok | Pengecekan otomatis pada lapangan dan tanggal yang sama |
| Salah hitung harga | Total harga dihitung di server dari durasi x harga per jam |
| Pesanan tidak terlacak | Riwayat dan status booking (`pending`, `confirmed`, `cancelled`) |
| Admin telat tahu pesanan baru | Badge dan notifikasi in-app |
| Slot tertahan pesanan yang tak dikonfirmasi | Pembatalan pesanan kedaluwarsa via CLI |

---

## Fitur Utama

<table>
<tr>
<td width="50%" valign="top">

### Pelanggan

- Registrasi dan login dengan validasi
- Logout dan pembatasan halaman berdasarkan session serta peran
- Katalog lapangan aktif
- Cari berdasarkan nama atau deskripsi
- Filter jenis permukaan
- Pilih tanggal dan rentang jam
- Lihat slot yang sudah terisi
- Buat booking berstatus `pending`
- Total harga dihitung otomatis di server
- Riwayat booking pribadi
- Batalkan booking `pending` milik sendiri
- Perlindungan dari jadwal bentrok

</td>
<td width="50%" valign="top">

### Admin

- Dashboard ringkasan bisnis
- CRUD lapangan (tambah, lihat, edit, hapus)
- Ubah nama, jenis permukaan, harga, deskripsi, dan status aktif lapangan
- Kelola jenis permukaan lewat popup
- Kalender bulanan dan slot harian per lapangan
- Daftar booking dengan filter status, tanggal, dan pencarian
- Lihat detail, edit jadwal, ubah status, dan hapus booking
- Konfirmasi atau batalkan booking
- Cegah bentrok saat mengaktifkan atau memindahkan booking
- Badge dan notifikasi booking baru (cek tiap 12 detik)

</td>
</tr>
</table>

<details>
<summary><b>Apa saja yang tampil di Dashboard Admin?</b></summary>

<br>

- Total lapangan
- Jumlah pengguna
- Booking pending
- Pendapatan terkonfirmasi
- Booking terbaru

</details>

<details>
<summary><b>Bagaimana aturan pengelolaan jenis permukaan?</b></summary>

<br>

Dibuka lewat tombol **Kelola jenis permukaan** di halaman Data Lapangan.

- Jenis dapat **ditambah, diedit, dan dihapus**.
- Jenis yang **masih dipakai** lapangan tidak dapat dihapus.
- Mengubah nama jenis akan **otomatis memperbarui** semua lapangan yang memakainya.

</details>

---

## Tampilan Aplikasi

### Login dan Daftar

<table>
<tr>
<td align="center" width="50%">
<img src="https://github.com/user-attachments/assets/121d5695-f8a5-4279-a83e-317fa774ae5d" alt="Halaman Login" />
<br><sub><b>Halaman Login</b></sub>
</td>
<td align="center" width="50%">
<img src="https://github.com/user-attachments/assets/8354e11d-7787-4c65-a438-8aa6f09cc649" alt="Halaman Registrasi" />
<br><sub><b>Halaman Registrasi</b></sub>
</td>
</tr>
</table>

### Pelanggan

<table>
<tr>
<td align="center" width="50%">
<img src="https://github.com/user-attachments/assets/9cefaaa0-d22b-4a05-94a1-82e8d639fa19" alt="Tampilan Pelanggan 1" />
<br><sub><b>Tampilan Pelanggan (1)</b></sub>
</td>
<td align="center" width="50%">
<img src="https://github.com/user-attachments/assets/a09ca79e-3b39-4494-a390-31c94b156a75" alt="Tampilan Pelanggan 2" />
<br><sub><b>Tampilan Pelanggan (2)</b></sub>
</td>
</tr>
</table>

### Admin

<table>
<tr>
<td align="center" width="50%">
<img src="https://github.com/user-attachments/assets/1f09bd44-5d92-4d42-9f0b-4b0937636bf4" alt="Tampilan Admin 1" />
<br><sub><b>Tampilan Admin (1)</b></sub>
</td>
<td align="center" width="50%">
<img src="https://github.com/user-attachments/assets/e96099f7-dcb2-422d-94e6-9ae04f854fb1" alt="Tampilan Admin 2" />
<br><sub><b>Tampilan Admin (2)</b></sub>
</td>
</tr>
<tr>
<td align="center" width="50%">
<img src="https://github.com/user-attachments/assets/c1e0e193-4ff3-4766-8f99-857356a8adb4" alt="Tampilan Admin 3" />
<br><sub><b>Tampilan Admin (3)</b></sub>
</td>
<td align="center" width="50%">
<img src="https://github.com/user-attachments/assets/5963bdbb-a418-4e31-8e5a-4b8f046f745a" alt="Tampilan Admin 4" />
<br><sub><b>Tampilan Admin (4)</b></sub>
</td>
</tr>
</table>

---

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP 8.2+ |
| Framework | CodeIgniter 4.7 (MVC) |
| Database | MySQL / MariaDB |
| Frontend | HTML, CSS, JavaScript |
| Dependency | Composer |
| Testing | PHPUnit |
| CLI | `php spark` |

### Persyaratan

- PHP **8.2** atau lebih baru
- Ekstensi PHP: `intl`, `mbstring`, `mysqli`, `json`, `mysqlnd`
- Composer
- MySQL/MariaDB (misalnya lewat XAMPP)
- Browser modern

---

## Instalasi

### 1. Masuk ke folder proyek

```bash
cd path/ke/FutsalHub
```

### 2. Instal dependency

```bash
composer install
```

### 3. Buat database

Buat database MySQL bernama **`futsal_booking`** dengan collation **`utf8mb4_unicode_ci`**.

### 4. Siapkan `.env`

Jika belum memiliki `.env`, salin file contoh:

```bash
cp env .env
php spark key:generate
```

### 5. Konfigurasi database

Edit file `.env`:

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

### 6. Jalankan migrasi

Pastikan service MySQL berjalan, lalu:

```bash
php spark migrate
php spark migrate:status
```

> [!NOTE]
> Tabel `field_types` dibuat oleh migrasi dan berisi jenis permukaan yang sudah dipakai lapangan beserta jenis tambahan dari admin. Tracking migrasi CI4 memakai tabel terpisah `ci4_migrations` agar tidak bertabrakan dengan tabel `migrations` lama.

### 7. Jalankan server

```bash
php spark serve --host 127.0.0.1 --port 8080
```

Buka **http://127.0.0.1:8080**

> [!TIP]
> Port 8080 terpakai? Gunakan port lain:
> ```bash
> php spark serve --host 127.0.0.1 --port 8081
> ```

---

## Akun Demo

| Peran | Email | Password |
|:-:|---|---|
| **Admin** | `admin@futsal.test` | `admin123` |
| **User** | `budi@mail.com` | `budi123` |

Akun registrasi baru otomatis berperan `user`. Password disimpan sebagai hash **bcrypt**.

> [!WARNING]
> Akun demo hanya untuk pengembangan lokal. Hapus atau ganti passwordnya sebelum aplikasi dipublikasikan ke server.

---

## Peran dan Hak Akses

| Peran | Hak Akses |
|:-:|---|
| **Tamu** | Hanya `/login` dan `/register` |
| **User** | Katalog lapangan, booking, riwayat, dan pembatalan booking sendiri |
| **Admin** | Seluruh panel pengelolaan di `/admin/*` |

### Peta Halaman

| URL | Peran | Fungsi |
|---|:-:|---|
| `/login` | Tamu | Login |
| `/register` | Tamu | Registrasi user |
| `/lapangan` | User | Katalog lapangan |
| `/booking/{fieldId}/create` | User | Pilih jadwal booking |
| `/riwayat` | User | Riwayat booking |
| `/admin` | Admin | Dashboard |
| `/admin/fields` | Admin | CRUD lapangan dan popup jenis permukaan |
| `/admin/schedule` | Admin | Kalender jadwal lapangan |
| `/admin/bookings` | Admin | Pengelolaan booking |

---

## Alur Booking

```mermaid
flowchart LR
    A([User login]) --> B[Pilih lapangan aktif]
    B --> C[Pilih tanggal dan jam]
    C --> D{Jadwal bentrok?}
    D -- Ya --> C
    D -- Tidak --> E[Booking tersimpan<br/>status: pending]
    E --> F[Admin menerima notifikasi]
    F --> G{Keputusan admin}
    G -- Konfirmasi --> H([confirmed])
    G -- Batalkan --> I([cancelled])
```

### Status Booking

| Status | Arti | Menutup Slot | Masuk Pendapatan |
|:-:|---|:-:|:-:|
| `pending` | Menunggu konfirmasi admin | Ya | Tidak |
| `confirmed` | Sudah dikonfirmasi | Ya | Ya |
| `cancelled` | Dibatalkan, slot kembali tersedia | Tidak | Tidak |

```mermaid
stateDiagram-v2
    [*] --> pending: Booking dibuat
    pending --> confirmed: Admin konfirmasi
    pending --> cancelled: User/Admin batalkan<br/>atau kedaluwarsa (CLI)
    confirmed --> cancelled: Admin batalkan
    cancelled --> pending: Admin aktifkan kembali<br/>(jika tidak bentrok)
```

<details>
<summary><b>Bagaimana konsep pengecekan bentrok?</b></summary>

<br>

Dua booking dianggap bentrok jika berada pada **lapangan dan tanggal yang sama**, berstatus **aktif** (bukan `cancelled`), dan rentang waktunya saling tumpang tindih:

```text
mulai_baru < selesai_lama  DAN  selesai_baru > mulai_lama
```

Contoh: booking **19.00-20.00** dan **20.00-21.00** tidak bentrok, karena yang satu berakhir tepat saat yang lain dimulai.

</details>

---

## Harga Lapangan

Harga disimpan sebagai **integer rupiah per jam** pada kolom `price_per_hour`.

| Contoh Input | Arti |
|---|---|
| `300000` | Rp 300.000 per jam |

**Contoh perhitungan:** lapangan Rp 300.000/jam dipesan 19.00-21.00 (2 jam)

```text
total_price = 2 jam x Rp 300.000 = Rp 600.000
```

Input menerima angka integer positif **tanpa titik atau koma**. Input browser menggunakan `step="1"`, sehingga angka seperti `300000` valid.

---

## Pembatalan Booking Kedaluwarsa (CLI)

Booking `pending` yang lama tidak dikonfirmasi akan menahan slot tanpa guna. Perintah berikut membatalkannya, dan hanya menyentuh booking `pending` yang `created_at`-nya melewati batas waktu.

| Kebutuhan | Perintah |
|---|---|
| Batas default (24 jam) | `php spark booking:cancel-expired` |
| Ubah batas waktu | `php spark booking:cancel-expired --hours=48` |
| Simulasi tanpa mengubah data | `php spark booking:cancel-expired --hours=24 --dry-run` |

> [!TIP]
> Jalankan `--dry-run` terlebih dahulu setelah mengubah batas waktu untuk melihat dampaknya.

### Penjadwalan dengan Cron

Menjalankan setiap jam:

```cron
0 * * * * cd /path/ke/FutsalHub && php spark booking:cancel-expired >> writable/logs/booking-cleanup.log 2>&1
```

<details>
<summary><b>Penjelasan baris cron</b></summary>

<br>

| Bagian | Arti |
|---|---|
| `0 * * * *` | Pada menit ke-0 setiap jam |
| `cd /path/ke/FutsalHub` | Masuk ke folder proyek |
| `>> writable/logs/booking-cleanup.log` | Simpan keluaran ke file log |
| `2>&1` | Sertakan pesan error ke log yang sama |

</details>

---

## Database

| Tabel | Isi |
|---|---|
| `users` | Akun pengguna dan peran |
| `fields` | Data lapangan, termasuk `price_per_hour` |
| `field_types` | Daftar jenis permukaan lapangan |
| `bookings` | Pesanan, termasuk `total_price`, status, dan `created_at` |

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : membuat
    FIELDS ||--o{ BOOKINGS : dipesan
    FIELD_TYPES ||--o{ FIELDS : mengelompokkan
```

- Satu user dapat memiliki banyak booking.
- Satu lapangan dapat dipesan berkali-kali.
- Satu jenis permukaan dapat dipakai banyak lapangan.

### Perintah Migrasi

```bash
php spark migrate
php spark migrate:status
php spark migrate:rollback
```

> [!CAUTION]
> Database testing **tidak boleh** menunjuk ke database aplikasi yang berisi data asli.

---

## Arsitektur dan Struktur Proyek

FutsalHub memakai pola **MVC** bawaan CodeIgniter 4.

```mermaid
flowchart LR
    B[Browser] --> R[Routes.php]
    R --> F{Filter<br/>auth / guest / admin}
    F --> C[Controller]
    C --> M[Model] <--> DB[(MySQL)]
    C --> V[View HTML]
    C --> VAL[Validation]
```

| Filter | Tugas |
|:-:|---|
| `guest` | Hanya untuk yang belum login (login dan registrasi) |
| `auth` | Wajib login (katalog, booking, riwayat) |
| `admin` | Wajib login dan berperan admin (semua `/admin/*`) |

```text
FutsalHub/
├── app/
│   ├── Commands/            Command CLI (mis. booking:cancel-expired)
│   ├── Controllers/         Controller user dan autentikasi
│   │   └── Admin/           Controller dashboard dan pengelolaan admin
│   ├── Models/              Model database
│   ├── Views/               Template halaman aplikasi
│   ├── Filters/             Filter autentikasi (auth, guest, admin)
│   ├── Config/Routes.php    Definisi rute
│   └── Database/Migrations/ Migrasi tambahan
├── public/assets/           CSS dan JavaScript
├── tests/                   PHPUnit test
├── writable/                Cache, log, session, dan upload
├── composer.json            Dependency PHP
├── phpunit.dist.xml         Konfigurasi PHPUnit
└── spark                    CLI CodeIgniter
```

---

## Keamanan

| Aspek | Penerapan |
|---|---|
| Validasi input | CodeIgniter Validation di server; error tampil pada form dan flash toast |
| Anti-CSRF | Semua form POST dilindungi CSRF |
| Password | `password_hash()` dan `password_verify()` (bcrypt) |
| Autentikasi | Filter `auth` dan `guest` berbasis session |
| Otorisasi | Filter `admin` membatasi fitur admin |
| Kepemilikan data | User hanya dapat membatalkan booking miliknya sendiri |
| Bentrok jadwal | Pengecekan mempertimbangkan status aktif dan rentang waktu |
| Integritas harga | `total_price` dihitung di server |
| Konsistensi data | Transaksi MySQL untuk perubahan data sensitif bila diperlukan |

> [!IMPORTANT]
> **Checklist deployment:**
> - Pastikan `.env` tidak ikut ter-commit.
> - Gunakan `CI_ENVIRONMENT = production` agar detail error tidak tampil ke publik.
> - Hapus atau ganti akun demo.

---

## Pengujian

```bash
# Tes unit kesehatan
vendor/bin/phpunit tests/unit/HealthTest.php

# Seluruh suite
vendor/bin/phpunit
```

> [!WARNING]
> Suite penuh dapat bergantung pada konfigurasi database testing. Jangan arahkan database testing ke database aplikasi yang berisi data asli.

---

## Troubleshooting

<details>
<summary><b>Port sudah digunakan</b></summary>

<br>

```bash
php spark serve --host 127.0.0.1 --port 8081
```

</details>

<details>
<summary><b>Database tidak tersambung</b></summary>

<br>

Periksa hal berikut:

- Service MySQL/MariaDB aktif.
- Nama database adalah `futsal_booking`.
- Username dan password di `.env` benar.
- Port database adalah `3306`.

Setelah mengubah `.env`, jalankan ulang aplikasi.

</details>

<details>
<summary><b>Migrasi tidak dikenali</b></summary>

<br>

```bash
php spark migrate:status
php spark migrate
```

</details>

<details>
<summary><b>Harga lapangan tidak valid</b></summary>

<br>

Masukkan nilai integer positif tanpa format titik atau koma, contohnya `300000`.

</details>

---

## Lisensi

Dirilis di bawah lisensi **MIT**. Lihat berkas [LICENSE](LICENSE) untuk detailnya.

<div align="center">

<br>

**Dibuat untuk tugas pemrograman web lanjut praktik**

<sub>Jika proyek ini bermanfaat, jangan lupa beri bintang pada repositori ini.</sub>

</div>
