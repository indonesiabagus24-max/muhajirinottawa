-- =========================================================
-- Database: masjid_muhajirin
-- Website Profil Masjid Muhajirin Ottawa, Sukoharjo
-- =========================================================

CREATE DATABASE IF NOT EXISTS masjid_muhajirin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE masjid_muhajirin;

-- ---------------------------------------------------------
-- Tabel: admin_users
-- ---------------------------------------------------------
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    role ENUM('super_admin','admin') NOT NULL DEFAULT 'admin',
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    last_login DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- CATATAN: Akun Super Admin PERTAMA dibuat otomatis melalui installer (install.php)
-- agar password di-hash dengan benar oleh PHP (password_hash), bukan ditulis manual di SQL ini.

-- ---------------------------------------------------------
-- Tabel: profil_masjid (single row settings table)
-- ---------------------------------------------------------
CREATE TABLE profil_masjid (
    id INT PRIMARY KEY DEFAULT 1,
    nama_masjid VARCHAR(150) NOT NULL DEFAULT 'Masjid Muhajirin Ottawa',
    alamat TEXT,
    desa_kelurahan VARCHAR(100),
    kecamatan VARCHAR(100) DEFAULT 'Sukoharjo',
    kabupaten VARCHAR(100) DEFAULT 'Sukoharjo',
    provinsi VARCHAR(100) DEFAULT 'Jawa Tengah',
    kode_pos VARCHAR(10),
    sejarah TEXT,
    visi TEXT,
    misi TEXT,
    telepon VARCHAR(30),
    whatsapp VARCHAR(30),
    email VARCHAR(100),
    facebook VARCHAR(150),
    instagram VARCHAR(150),
    youtube VARCHAR(150),
    tiktok VARCHAR(150),
    gmaps_embed TEXT,
    gmaps_link VARCHAR(255),
    latitude DECIMAL(10,7) DEFAULT NULL,
    longitude DECIMAL(10,7) DEFAULT NULL,
    kode_kota_kemenag VARCHAR(10) DEFAULT '1610' COMMENT 'Kode kota/kab kemenag (myquran.com) - default Sukoharjo',
    logo VARCHAR(255) DEFAULT NULL,
    foto_masjid VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO profil_masjid (id, nama_masjid, alamat, sejarah, visi, misi, telepon, whatsapp, email, kode_kota_kemenag)
VALUES (1, 'Masjid Muhajirin Ottawa', 'Perumahan Ottawa, Sukoharjo, Jawa Tengah',
'Tuliskan sejarah berdirinya Masjid Muhajirin Ottawa di sini melalui Panel Admin.',
'Menjadi pusat ibadah, dakwah, dan pembinaan umat yang makmur dan berakhlak mulia.',
'1. Menyelenggarakan ibadah secara rutin dan berjamaah.\n2. Menyelenggarakan kajian dan pendidikan Islam.\n3. Membina generasi muda melalui TPQ dan Remaja Masjid.',
'0271-000000', '6281200000000', 'info@masjidmuhajirin-ottawa.id', '1610');

-- ---------------------------------------------------------
-- Tabel: slideshow (foto beranda)
-- ---------------------------------------------------------
CREATE TABLE slideshow (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) DEFAULT NULL,
    keterangan VARCHAR(255) DEFAULT NULL,
    gambar VARCHAR(255) NOT NULL,
    urutan INT NOT NULL DEFAULT 0,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: jadwal_kajian
-- ---------------------------------------------------------
CREATE TABLE jadwal_kajian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori ENUM('muslimin','muslimat','umum') NOT NULL DEFAULT 'umum',
    tipe ENUM('rutin','insidental') NOT NULL DEFAULT 'rutin',
    pemateri VARCHAR(150) DEFAULT NULL,
    hari VARCHAR(30) DEFAULT NULL COMMENT 'Untuk kajian rutin, misal: Setiap Ahad',
    tanggal DATE DEFAULT NULL COMMENT 'Untuk kajian insidental/khusus',
    jam_mulai TIME DEFAULT NULL,
    jam_selesai TIME DEFAULT NULL,
    tempat VARCHAR(150) DEFAULT 'Masjid Muhajirin Ottawa',
    deskripsi TEXT,
    poster VARCHAR(255) DEFAULT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: tpq_info
-- ---------------------------------------------------------
CREATE TABLE tpq_info (
    id INT PRIMARY KEY DEFAULT 1,
    nama_tpq VARCHAR(150) DEFAULT 'TPQ Masjid Muhajirin Ottawa',
    deskripsi TEXT,
    jadwal TEXT,
    syarat_pendaftaran TEXT,
    biaya TEXT,
    kontak_pendaftaran VARCHAR(100),
    foto VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO tpq_info (id, nama_tpq, deskripsi) VALUES
(1, 'TPQ Masjid Muhajirin Ottawa', 'Taman Pendidikan Al-Quran untuk putra-putri jamaah, lengkapi melalui Panel Admin.');

-- ---------------------------------------------------------
-- Tabel: donasi_channel (rekening / e-wallet / QRIS)
-- ---------------------------------------------------------
CREATE TABLE donasi_channel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis ENUM('bank','ewallet','qris') NOT NULL DEFAULT 'bank',
    nama_penyedia VARCHAR(100) NOT NULL COMMENT 'Nama bank / e-wallet, misal: BSI, OVO, dll',
    nomor_rekening VARCHAR(50) DEFAULT NULL,
    atas_nama VARCHAR(150) DEFAULT NULL,
    gambar_qris VARCHAR(255) DEFAULT NULL,
    keterangan VARCHAR(255) DEFAULT NULL,
    urutan INT NOT NULL DEFAULT 0,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: buku_tamu
-- ---------------------------------------------------------
CREATE TABLE buku_tamu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    no_hp VARCHAR(30) DEFAULT NULL,
    pesan TEXT NOT NULL,
    ip_address VARCHAR(50) DEFAULT NULL,
    status ENUM('tampil','sembunyi') NOT NULL DEFAULT 'tampil',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: remarin_info (Remaja Masjid Muhajirin)
-- ---------------------------------------------------------
CREATE TABLE remarin_info (
    id INT PRIMARY KEY DEFAULT 1,
    deskripsi TEXT,
    struktur TEXT,
    kegiatan TEXT,
    kontak VARCHAR(100),
    foto VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO remarin_info (id, deskripsi) VALUES
(1, 'REMARIN (Remaja Masjid Muhajirin) adalah wadah pembinaan generasi muda muslim di lingkungan Masjid Muhajirin Ottawa. Lengkapi melalui Panel Admin.');

-- ---------------------------------------------------------
-- Tabel: visitor_stats (statistik pengunjung harian)
-- ---------------------------------------------------------
CREATE TABLE visitor_stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL UNIQUE,
    jumlah INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: activity_log (opsional, log aktivitas admin)
-- ---------------------------------------------------------
CREATE TABLE activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT DEFAULT NULL,
    aktivitas VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
