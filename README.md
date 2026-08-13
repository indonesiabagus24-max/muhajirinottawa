# Website Profil Masjid Muhajirin Ottawa, Sukoharjo

Website profil masjid berbasis **PHP native (PDO) + MySQL**, siap dideploy di hosting
shared cPanel maupun VPS. Tanpa framework, tanpa `composer install` — tinggal upload dan jalankan installer.

## Fitur

### Halaman Publik
- Beranda dengan slideshow foto otomatis + jadwal sholat hari ini
- Profil Masjid (sejarah, visi, misi, kontak, media sosial, Google Maps)
- Jadwal Kajian Muslimin & Muslimat (rutin & insidental/khusus)
- Informasi TPQ
- Donasi (rekening bank / e-wallet / QRIS)
- Buku Tamu (pengunjung dapat mengisi pesan, dengan anti-spam honeypot + rate limit)
- REMARIN (Remaja Masjid Muhajirin): deskripsi, struktur, kegiatan
- **Jadwal Sholat 2 jenis:**
  1. Berdasarkan lokasi Masjid (kode kota Kemenag, default Kab. Sukoharjo) — otomatis tampil di Beranda & halaman Jadwal Sholat.
  2. Berdasarkan GPS perangkat pengunjung — dicocokkan otomatis ke kabupaten/kota Kemenag terdekat.
- Statistik jumlah pengunjung (harian & total) ditampilkan di footer.

### Panel Admin (`/admin`) — Multi User
- Login aman: password di-hash (bcrypt), proteksi CSRF di semua form, rate-limit percobaan login, session regenerate saat login.
- Dashboard ringkasan statistik.
- Kelola Profil Masjid (upload logo, foto masjid, alamat, sejarah, visi/misi, kontak, sosmed, embed Google Maps, kode kota Kemenag dengan fitur pencarian).
- Kelola Slideshow (upload/hapus/atur urutan gambar).
- Kelola Jadwal Kajian (rutin/insidental, kategori muslimin/muslimat/umum, poster).
- Kelola Informasi TPQ.
- Kelola REMARIN.
- Kelola Channel Donasi (bank/e-wallet/QRIS + upload gambar QRIS).
- Moderasi Buku Tamu (tampilkan/sembunyikan/hapus, hapus massal, filter).
- Kelola Akun Admin — **khusus Super Admin** (tambah/edit/hapus admin, atur role & status, sistem mencegah menghapus/menonaktifkan Super Admin terakhir).
- Ganti password akun sendiri (semua role).

---

## Struktur Folder

```
masjid-muhajirin/
├── admin/                  # Panel admin
│   ├── includes/           # header & footer khusus admin (sidebar dsb)
│   └── *.php
├── api/                    # Endpoint proxy JSON (jadwal sholat Kemenag & GPS)
├── assets/
│   ├── css/                # style.css (publik), admin.css (panel admin)
│   ├── js/                 # main.js (slideshow, jadwal sholat, GPS, dsb)
│   └── img/                # aset statis (logo default, placeholder gambar)
├── config/                 # database.php (kredensial DB) — dibuat otomatis oleh installer
├── includes/                # header/footer publik + functions.php (helper & keamanan)
├── sql/database.sql         # skema database lengkap
├── uploads/                 # folder upload gambar (dibuat otomatis, PHP dinonaktifkan di sini)
├── install.php              # installer web (WAJIB dihapus setelah instalasi selesai)
└── *.php                    # halaman-halaman publik (index, profil, dsb)
```

---

## Cara Deploy (Hosting cPanel / Shared Hosting)

1. **Upload seluruh isi folder** `masjid-muhajirin/` ke `public_html` (atau subfolder domain Anda) via File Manager / FTP.
2. Pastikan PHP versi **8.0 atau lebih baru** aktif (cek di menu "Select PHP Version" pada cPanel), dengan ekstensi **PDO MySQL**, **GD/Fileinfo**, dan **cURL** aktif.
3. Buka `https://domainanda.com/install.php` di browser.
4. Isi form:
   - **Koneksi Database**: host (biasanya `localhost`), nama database, username & password database (buat dulu database & user MySQL dari cPanel jika hosting tidak mengizinkan `CREATE DATABASE` otomatis).
   - **Akun Super Admin**: username, nama lengkap, email, dan password login pertama Anda.
5. Klik **Mulai Instalasi**. Installer akan otomatis:
   - Membuat seluruh tabel database dari `sql/database.sql`.
   - Membuat akun Super Admin pertama (password di-hash otomatis).
   - Menulis ulang `config/database.php` dengan kredensial yang Anda isi.
   - Mengunci dirinya sendiri (membuat file `install.lock`).
6. **PENTING — Setelah instalasi berhasil, HAPUS file `install.php` dari server** (dan file `install.lock` boleh dibiarkan atau dihapus juga, keduanya tidak dibutuhkan lagi).
7. Login ke panel admin di `https://domainanda.com/admin/login.php`, lalu segera lengkapi:
   - Profil Masjid (termasuk kode kota Kemenag jika bukan Sukoharjo).
   - Slideshow, Jadwal Kajian, TPQ, Donasi, REMARIN sesuai kebutuhan.

### Jika `install.php` tidak bisa dipakai (hosting membatasi CREATE DATABASE dari PHP)
1. Buat database & user MySQL manual dari cPanel, lalu import `sql/database.sql` melalui phpMyAdmin.
2. Edit `config/database.php` manual dengan kredensial database Anda.
3. Buat akun Super Admin pertama manual lewat phpMyAdmin — jalankan query berikut setelah mengganti `HASH_DISINI` dengan hasil `password_hash()` (gunakan halaman `install.php` di komputer lokal/XAMPP untuk generate hash, atau tool online bcrypt generator terpercaya):
   ```sql
   INSERT INTO admin_users (username, password, nama_lengkap, role, status)
   VALUES ('superadmin', 'HASH_DISINI', 'Super Administrator', 'super_admin', 'aktif');
   ```

---

## Cara Deploy (Lokal — XAMPP/Laragon/MAMP)

1. Salin folder `masjid-muhajirin/` ke `htdocs/` (XAMPP) atau `www/` (Laragon).
2. Jalankan Apache + MySQL.
3. Buka `http://localhost/masjid-muhajirin/install.php` dan ikuti langkah instalasi seperti di atas (host database `localhost`, user `root`, password kosongkan sesuai default XAMPP).
4. Set `BASE_URL` di `config/config.php` jika perlu (kosongkan `''` jika di root, atau isi `/masjid-muhajirin` jika di subfolder — installer akan menuliskan ulang `config/database.php` saja, `BASE_URL` di `config/config.php` perlu disesuaikan manual bila nama foldernya berbeda).

---

## Integrasi Jadwal Sholat

Website menggunakan API publik **[api.myquran.com](https://api.myquran.com)** (bersumber dari data Kementerian Agama RI / Bimas Islam) melalui file proxy di folder `/api/`:

- `api/kemenag-jadwal.php` — jadwal sholat harian berdasarkan kode kota Kemenag yang diatur di Profil Masjid (default `1610` = Kab. Sukoharjo).
- `api/kemenag-cari-kota.php` — pencarian kode kota/kabupaten Kemenag (dipakai di form Profil Masjid admin).
- `api/gps-jadwal.php` — mendeteksi kabupaten/kota dari koordinat GPS pengunjung (reverse geocoding via OpenStreetMap Nominatim), lalu mencocokkannya ke kode kota Kemenag terdekat untuk mengambil jadwal sholat.

> Pastikan hosting Anda mengizinkan koneksi keluar (outbound) via cURL/`allow_url_fopen`. Sebagian besar shared hosting mendukung ini secara default.

---

## Keamanan yang Sudah Diterapkan

- Password admin di-hash dengan `password_hash()` (bcrypt).
- Proteksi CSRF token pada seluruh form POST (publik & admin).
- Prepared statements (PDO) di seluruh query — aman dari SQL Injection.
- Validasi & filter upload gambar (ekstensi, ukuran maks 3MB, verifikasi `getimagesize`).
- Folder `uploads/` dikunci agar PHP tidak bisa dieksekusi di dalamnya (`.htaccess`).
- Folder `config/`, `includes/`, `sql/` diblokir dari akses langsung browser (`.htaccess`).
- Rate-limit percobaan login (maks 5x/5menit) dan `session_regenerate_id()` saat login berhasil.
- Sistem mencegah penghapusan/penonaktifan akun **Super Admin** terakhir agar admin tidak terkunci dari sistemnya sendiri.
- Honeypot + rate-limit sederhana pada form Buku Tamu untuk mengurangi spam.

## Catatan Server

- **PHP** ≥ 8.0, ekstensi: `pdo_mysql`, `curl` atau `allow_url_fopen`, `gd`/`fileinfo`.
- **MySQL** ≥ 5.7 / MariaDB ≥ 10.2.
- Web server: Apache (dengan `mod_rewrite` & dukungan `.htaccess`) atau Nginx (perlu konversi aturan `.htaccess` ke `location` block secara manual bila menggunakan Nginx).

Selamat menggunakan — Barakallahu fiikum. 🕌
