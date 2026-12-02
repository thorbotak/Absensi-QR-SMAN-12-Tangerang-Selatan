# Sistem Informasi Absensi Siswa Berbasis QR Code

Aplikasi web absensi siswa SMA Negeri 12 Tangerang Selatan. Guru menampilkan QR Code berisi kode 6 digit yang berlaku 15 menit, lalu siswa memindainya (atau mengetik kodenya) untuk tercatat hadir. Aplikasi juga mencakup rekap kehadiran, koreksi kehadiran oleh admin, agenda (jurnal) mengajar guru, rekap kehadiran guru, dan manajemen pengguna.

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 10 (PHP) |
| Basis data | MySQL / MariaDB |
| Tampilan | Blade + Bootstrap 5 (aset lokal di `public/admintemplate`, `public/css/absensi.css`) |
| QR Code | `simplesoftwareio/simple-qrcode` (membuat QR), `html5-qrcode` (memindai lewat kamera) |
| Ekspor | `table2excel` (unduh rekap Excel dari browser) |

Proyek **tidak memerlukan Node.js/npm**. Folder `vendor/` sudah disertakan, sehingga `composer install` tidak wajib.

---

## Daftar isi

1. [Prasyarat](#1-prasyarat)
2. [Instalasi cepat](#2-instalasi-cepat)
3. [Konfigurasi `.env`](#3-konfigurasi-env)
4. [Akun login (credential)](#4-akun-login-credential)
5. [Data simulasi (opsional)](#5-data-simulasi-opsional)
6. [Alur penggunaan](#6-alur-penggunaan)
7. [Hak akses per role](#7-hak-akses-per-role)
8. [Daftar perintah](#8-daftar-perintah)
9. [Struktur folder penting](#9-struktur-folder-penting)
10. [Catatan penting](#10-catatan-penting)
11. [Mengatasi masalah umum](#11-mengatasi-masalah-umum)

---

## 1. Prasyarat

| Perangkat lunak | Versi | Keterangan |
|---|---|---|
| PHP | **8.1, 8.2, atau 8.3** | PHP 8.4 tidak disarankan (muncul pesan *Deprecated* dari pustaka tanggal) |
| MySQL atau MariaDB | MySQL 8 / MariaDB 10.4+ | XAMPP, Laragon, atau MySQL biasa |
| Composer 2 | opsional | Hanya jika ingin memasang ulang folder `vendor/` |
| Browser | Chrome, Edge, Firefox, Safari terbaru | Akses kamera diperlukan untuk scan QR |

Ekstensi PHP yang dibutuhkan: `pdo_mysql`, `mbstring`, `openssl`, `xml`, `dom`, `fileinfo`, `tokenizer`, `ctype`, `curl`, `gd`. Pada XAMPP/Laragon ekstensi ini umumnya sudah aktif.

Cek versi PHP:

```bash
php -v
```

## 2. Instalasi cepat

Semua perintah dijalankan dari **folder proyek** (folder yang berisi file `artisan`).

**Langkah 1. Salin file konfigurasi dan buat kunci aplikasi**

```bash
cp .env.example .env          # Windows (CMD): copy .env.example .env
php artisan key:generate
```

**Langkah 2. Nyalakan MySQL dan buat database kosong bernama `absensi_qr`**

- XAMPP/Laragon: nyalakan MySQL dari control panel, buka phpMyAdmin, lalu buat database `absensi_qr`.
- Atau lewat terminal:

```bash
mysql -u root -p -e "CREATE DATABASE absensi_qr"
```

Jika user/password MySQL Anda bukan `root` tanpa password, sesuaikan dulu di `.env` (lihat bagian 3).

**Langkah 3. Buat tabel dan isi akun awal**

```bash
php artisan migrate --seed
```

**Langkah 4. (Opsional) Isi data simulasi kelas & siswa** agar alur absensi bisa langsung dicoba

```bash
php artisan db:seed --class=SimulasiSeeder
```

**Langkah 5. Jalankan aplikasi**

```bash
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser. Untuk menghentikan server, tekan `Ctrl + C` di terminal.

> Jika folder `vendor/` tidak ada atau rusak, jalankan `composer install` sebelum langkah 1. Pada PHP 8.3 gunakan `composer install --ignore-platform-req=php`, karena salah satu paket di `composer.lock` membatasi versi PHP di bawah 8.3.

## 3. Konfigurasi `.env`

Nilai bawaan di `.env.example` sudah disesuaikan untuk aplikasi ini. Biasanya hanya bagian database yang perlu disesuaikan dengan MySQL di komputer Anda:

```env
APP_NAME="Absensi QR"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306          # ganti jika MySQL Anda memakai port lain
DB_DATABASE=absensi_qr
DB_USERNAME=root      # user MySQL
DB_PASSWORD=          # password MySQL (kosong pada XAMPP bawaan)
```

| Variabel | Fungsi |
|---|---|
| `APP_KEY` | Diisi otomatis oleh `php artisan key:generate`. Wajib ada. |
| `APP_DEBUG` | `true` menampilkan detail error (untuk pengembangan). |
| `DB_*` | Koneksi ke MySQL. |
| `SESSION_DRIVER=file` | Sesi login disimpan di `storage/framework/sessions`. |

Setelah mengubah `.env` saat server sedang berjalan, jalankan `php artisan optimize:clear` lalu nyalakan ulang `php artisan serve`.

**Jangan mengubah `timezone` di `config/app.php`.** Aplikasi menghitung waktu WIB dengan cara `UTC + 7 jam` di dalam kode. Jika timezone diganti menjadi `Asia/Jakarta`, jam absensi akan bergeser 7 jam.

## 4. Akun login (credential)

### Akun dari `php artisan migrate --seed`

Semua akun memakai password **`12345`**.

| Role | Email | Nama | NIP/NISN | Halaman setelah login |
|---|---|---|---|---|
| Admin | `admin@gmail.com` | admin | 999 | Management User |
| Guru | `guru@gmail.com` | guru | 888 | Kelas Hari Ini |
| Siswa | `siswa@gmail.com` | siswa | 240601201 | Kelas Hari Ini |
| Guru | `putin@gmail.com`, `erdogan@gmail.com`, `winston@gmail.com`, `saddam@gmail.com`, `mao@gmail.com` | guru contoh (memiliki 60 data agenda tahun ajaran 2023/2024) | 9991–9995 | Kelas Hari Ini |

### Akun dari `SimulasiSeeder` (opsional)

Password semua akun: **`12345`**.

| Role | Email | Nama |
|---|---|---|
| Guru | `sari@guru.test` | Sari Wulandari |
| Guru | `budi@guru.test` | Budi Santoso |
| Siswa | `andi@siswa.test`, `bunga@siswa.test`, `citra@siswa.test`, `dimas@siswa.test`, `eka@siswa.test`, `fajar@siswa.test` | Andi, Bunga, Citra, Dimas, Eka, Fajar |

### Akun baru

- **Siswa** dapat mendaftar sendiri lewat tautan **Registrasi** di halaman login (password minimal 8 karakter; email divalidasi lewat DNS sehingga perlu koneksi internet dan domain email yang nyata).
- **Guru** didaftarkan oleh admin melalui menu **Registrasi Guru**.

### Basis data

| Item | Nilai bawaan |
|---|---|
| Host / port | `127.0.0.1` / `3306` |
| Database | `absensi_qr` |
| User / password | `root` / (kosong), sesuaikan dengan MySQL Anda |

## 5. Data simulasi (opsional)

```bash
php artisan db:seed --class=SimulasiSeeder
```

Perintah ini menambahkan:

- Guru Sari Wulandari dan Budi Santoso, serta enam siswa (lihat bagian 4).
- Tiga kelas **XI IPA 1** (Matematika 07.00 dan Fisika 09.30 oleh Sari, Informatika 10.30 oleh Budi) yang dijadwalkan pada **hari perintah ini dijalankan**, sehingga langsung muncul di *Kelas Hari Ini*. Keenam siswa sudah menjadi anggota ketiga kelas tersebut.
- Satu kelas Matematika XI IPA 2 di hari lain.
- Riwayat dua pertemuan Matematika sebelumnya (7 dan 14 hari lalu) dan beberapa agenda kelas.

Perintah ini aman dijalankan ulang: data simulasi lama diganti tanpa menyentuh data lain. Jalankan ulang di hari lain bila ingin kelas simulasi muncul lagi di *Kelas Hari Ini*.

## 6. Alur penggunaan

Gunakan **dua browser terpisah** (misalnya browser biasa untuk guru dan jendela Incognito untuk siswa), karena satu browser hanya dapat login dengan satu akun dalam satu waktu.

### 6.1 Absensi dengan QR Code (guru dan siswa)

| No | Pengguna | Langkah | Hasil |
|---|---|---|---|
| 1 | Guru | Login, lalu pada **Kelas Hari Ini** klik **Buka Absensi** pada kelas yang akan diajar | Halaman *Absensi Kelas* terbuka |
| 2 | Guru | Klik **Generate QR Code** | QR Code dan kode 6 digit tampil, berlaku 15 menit. Semua siswa anggota kelas tercatat **Alfa** untuk pertemuan hari ini |
| 3 | Siswa | Login, lalu pada **Kelas Hari Ini** klik **Scan QR** pada kelas yang sama | Halaman pemindai terbuka |
| 4 | Siswa | Klik **Request Camera Permissions**, izinkan kamera, arahkan ke QR Code. Cara lain: ketik 6 digit kode lalu klik **Submit** | Pesan *"Berhasil melakukan absensi"*, status menjadi **Hadir** |
| 5 | Guru | Muat ulang halaman Absensi | Status siswa terlihat **Hadir**. Status hari ini dapat diubah manual dengan tombol **H / S / I / A** |
| 6 | Guru | Klik **Rekap Kehadiran** (atau menu *Daftar Kelas* → **Rekap**) | Rekap per siswa dan per pertemuan, filter bulan, unduh Excel (**Download Rekap** / **Download Harian**) |

Kelas baru dibuat guru melalui **Daftar Kelas → Tambah Kelas**. Siswa bergabung ke kelas melalui **Daftar Kelas** dengan memasukkan **ID Kelas** yang dibagikan guru.

### 6.2 Koreksi kehadiran pertemuan yang sudah lewat (admin)

| No | Langkah | Hasil |
|---|---|---|
| 1 | Login sebagai `admin@gmail.com` | Halaman Management User |
| 2 | Klik menu **Absensi Siswa** | Daftar semua kelas (dapat dicari berdasarkan pelajaran, kelas, atau guru) |
| 3 | Klik **Rekap** pada kelas yang dimaksud | Halaman *Daftar Siswa: {Pelajaran} ({Kelas})* |
| 4 | Pada tabel **Kehadiran per pertemuan**, pilih status baru (Hadir/Sakit/Izin/Alfa) pada sel siswa dan tanggal yang ingin dikoreksi | Pesan *"Status kehadiran berhasil diperbarui."* dan tabel diperbarui |

### 6.3 Agenda kelas dan rekap guru

- **Guru:** menu **Agenda Kelas** untuk mengisi jurnal mengajar (tanggal, kelas, jam, pelajaran, bahasan, tugas, kehadiran guru).
- **Admin:** menu **Agenda Kelas** untuk melihat, mencari, dan mencetak agenda; menu **Absensi Guru** untuk rekap kehadiran guru per bulan beserta cetaknya.

## 7. Hak akses per role

| Aksi | Siswa | Guru | Admin |
|---|---|---|---|
| Scan QR / ketik kode absensi, riwayat absensi, gabung kelas | ✓ | – | – |
| Kelola kelas, generate QR, agenda kelas | – | ✓ | – |
| Ubah status kehadiran **hari ini** | – | ✓ | ✓ (lewat Rekap) |
| Ubah status kehadiran **pertemuan yang sudah lewat** | – | ✗ ditolak | ✓ |
| Management user, registrasi guru, rekap agenda & absensi guru | – | – | ✓ |

Aturan koreksi kehadiran diperiksa di sisi server (`app/Http/Controllers/AbsensiController.php`):

- Guru yang mencoba mengubah pertemuan yang sudah lewat mendapat pesan *"Absensi tanggal yang sudah lewat hanya dapat diubah oleh admin."*
- Tombol H/S/I/A hanya mengubah data absensi kelas tersebut **pada hari ini**. Jika data hari ini belum ada (QR belum dibuat), perubahan ditolak dengan pesan yang menjelaskan hal itu.
- Halaman di luar hak akses role menghasilkan **403 Forbidden**.

## 8. Daftar perintah

| Perintah | Fungsi |
|---|---|
| `cp .env.example .env` | Membuat file konfigurasi |
| `php artisan key:generate` | Membuat `APP_KEY` |
| `php artisan migrate --seed` | Membuat tabel dan mengisi akun awal |
| `php artisan db:seed --class=SimulasiSeeder` | Menambah data simulasi kelas & siswa (hari ini) |
| `php artisan migrate:fresh --seed` | **Menghapus semua tabel** lalu membuat ulang dari awal (reset data) |
| `php artisan serve` | Menjalankan aplikasi di http://127.0.0.1:8000 |
| `php artisan serve --port=8080` | Menjalankan di port lain jika 8000 terpakai |
| `php artisan route:list` | Melihat daftar seluruh route |
| `php artisan optimize:clear` | Membersihkan cache konfigurasi, route, dan view |
| `composer install` | Memasang ulang dependensi PHP (opsional, lihat bagian 2) |

## 9. Struktur folder penting

```
app/Http/Controllers/     Logika aplikasi
  LoginController           login, logout, pengalihan per role
  RegisterController        registrasi siswa
  HomeController            kelas hari ini (guru & siswa), halaman absensi guru
  AbsensiController         generate QR, submit absensi, ubah status, riwayat
  DaftarKelasController     daftar kelas, rekap kehadiran, halaman Absensi Siswa (admin)
  AgendaKelasController     agenda kelas, rekap absensi guru
  ManagementController      management user, registrasi guru
  QrcodeController          halaman pemindai QR
app/Http/Middleware/CheckRole.php   pembatasan akses per role (alias: cekRole)
app/Models/               Model Eloquent (User, Kelas, Absensi, waktuAbsen, Agenda, ...)
database/migrations/      Struktur tabel
database/seeders/         DatabaseSeeder (akun awal), SimulasiSeeder (data simulasi)
resources/views/          Tampilan Blade per role (siswa, guru, admin, managementUser, ...)
routes/web.php            Seluruh route dan middleware-nya
public/                   Aset statis (CSS, JS, gambar, audio)
```

Tabel utama: `users` (semua role), `kelas`, `kelasSiswa` (keanggotaan siswa di kelas), `absensi` (status per siswa per pertemuan), `waktuAbsen` (tanggal pertemuan per kelas), `agenda` (jurnal mengajar).

## 10. Catatan penting

- **Kamera hanya dapat diakses di `localhost` / `127.0.0.1` atau melalui HTTPS.** Jika aplikasi dibuka dari perangkat lain lewat alamat IP biasa (http), kamera tidak aktif; kode tetap bisa diketik manual, atau gunakan opsi **Scan an Image File** pada pemindai.
- Kelas hanya muncul di *Kelas Hari Ini* bila **hari** kelas sama dengan hari ini.
- Pertemuan tercatat saat guru menekan **Generate QR Code** pertama kali pada hari tersebut. Admin hanya dapat mengoreksi pertemuan yang sudah tercatat.
- Siswa yang sudah tercatat Hadir, Sakit, atau Izin pada hari itu tidak dapat membuka halaman scan kelas tersebut lagi (pesan *"Anda sudah absen!"*).
- Tombol **Download Rekap/Harian** menghasilkan file `.xlsx`.

## 11. Mengatasi masalah umum

| Gejala | Penyebab dan solusi |
|---|---|
| *No application encryption key has been specified* | Jalankan `php artisan key:generate`. |
| *SQLSTATE[HY000] [2002] Connection refused* | MySQL belum berjalan, atau `DB_HOST`/`DB_PORT` di `.env` salah. |
| *SQLSTATE[HY000] [1045] Access denied* | `DB_USERNAME`/`DB_PASSWORD` di `.env` tidak sesuai. |
| *SQLSTATE[HY000] [1049] Unknown database* | Database `absensi_qr` belum dibuat (bagian 2, langkah 2). |
| *Failed to listen on 127.0.0.1:8000* | Port 8000 terpakai. Jalankan `php artisan serve --port=8080`. |
| Muncul pesan *Deprecated* di halaman | Anda memakai PHP 8.4. Gunakan PHP 8.1–8.3. |
| `composer install` gagal: *nette/schema requires php <8.3* | Gunakan `composer install --ignore-platform-req=php`, atau PHP 8.1/8.2. Langkah ini tidak perlu jika folder `vendor/` sudah ada. |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan optimize:clear`, lalu nyalakan ulang server. |
| Kelas tidak muncul di *Kelas Hari Ini* | Hari kelas tidak sama dengan hari ini. Ubah hari kelas di *Daftar Kelas → Edit*, atau jalankan ulang `SimulasiSeeder`. |
| Kamera tidak menyala | Buka lewat `http://127.0.0.1:8000` (bukan alamat IP), dan izinkan akses kamera di browser. |
| Registrasi ditolak padahal email benar | Validasi email memeriksa domain lewat DNS; komputer perlu terhubung ke internet dan domain email harus nyata (misalnya gmail.com). |
| Error *Permission denied* pada folder `storage` (Linux/macOS) | Jalankan `chmod -R 775 storage bootstrap/cache`. |
