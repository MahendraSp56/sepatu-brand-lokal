-- Database Galeri Sepatu Lokal
-- Cara pakai di XAMPP: buka http://localhost/phpmyadmin, pilih tab Import,
-- pilih berkas ini, lalu klik Import (atau Go).
-- Mengimpor ulang berkas ini akan mengembalikan data contoh, akun admin, dan akun pembeli contoh,
-- lalu menghapus semua pesanan dan akun pembeli lain.

CREATE DATABASE IF NOT EXISTS galeri_sepatu
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE galeri_sepatu;

DROP TABLE IF EXISTS pesanan_item;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS warna_sepatu;
DROP TABLE IF EXISTS sepatu;
DROP TABLE IF EXISTS pelanggan;
DROP TABLE IF EXISTS pengguna;

-- Akun pengelola. Password disimpan sebagai hash dari password_hash(), bukan teks aslinya.
CREATE TABLE pengguna (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(30)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_pengguna_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun bawaan untuk demo: username admin, password galeri123.
INSERT INTO pengguna (username, password_hash) VALUES
('admin', '$2y$10$X7TxrJf1Pcm7hsbSC/.mm.uzzpWOg/8615fiU/QnixCECAZ2dmJ8a');

-- Akun pembeli yang dibuat lewat halaman Daftar. Satu email hanya untuk satu akun.
CREATE TABLE pelanggan (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama          VARCHAR(60)  NOT NULL,
  email         VARCHAR(100) NOT NULL,
  whatsapp      VARCHAR(13)  NOT NULL,
  jenis_kelamin VARCHAR(10)  NOT NULL DEFAULT '',   -- Laki-laki, Perempuan, atau kosong
  tanggal_lahir DATE         NULL,                  -- boleh kosong
  alamat        VARCHAR(200) NOT NULL DEFAULT '',
  kota          VARCHAR(60)  NOT NULL DEFAULT '',
  kode_pos      VARCHAR(5)   NOT NULL DEFAULT '',
  password_hash VARCHAR(255) NOT NULL,
  dibuat_pada   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_pelanggan_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun pembeli contoh untuk demo: email rani@example.com, password pembeli123.
INSERT INTO pelanggan (nama, email, whatsapp, jenis_kelamin, tanggal_lahir, alamat, kota, kode_pos, password_hash) VALUES
('Rani Pratiwi', 'rani@example.com', '081234567890', 'Perempuan', '2004-05-17',
 'Jl. Kenanga Raya No. 17', 'Semarang', '50132', '$2y$10$v66.yQTknh.y40oR7qzcIO4nr4nvr5VZTywZbYOS8I0.lXGmlaQia');

-- Satu baris = satu model sepatu yang dijual.
-- warna, kode_warna, dan foto adalah warna utama; fotonya menjadi sampul di kartu katalog.
CREATE TABLE sepatu (
  id          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(60)      NOT NULL,
  pembuat     VARCHAR(60)      NOT NULL,
  kategori    VARCHAR(20)      NOT NULL,             -- Sneakers, Formal, Sandal, Olahraga
  ukuran_min  TINYINT UNSIGNED NOT NULL,             -- 35 sampai 46
  ukuran_maks TINYINT UNSIGNED NOT NULL,             -- 35 sampai 46, tidak lebih kecil dari ukuran_min
  harga       INT UNSIGNED     NOT NULL,             -- rupiah, 10.000 sampai 5.000.000
  status      VARCHAR(10)      NOT NULL DEFAULT 'Tersedia',  -- Tersedia atau Pre-order
  warna       VARCHAR(30)      NOT NULL,             -- nama warna utama, misalnya Hitam
  kode_warna  CHAR(7)          NOT NULL,             -- kode warna utama untuk bulatan warna, misalnya #262626
  foto        VARCHAR(100)     NOT NULL,             -- foto warna utama, nama berkas di folder uploads
  dibuat_pada DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Warna lain dari satu sepatu, masing-masing dengan fotonya sendiri.
-- Jika sepatunya dihapus, warnanya ikut terhapus (ON DELETE CASCADE).
CREATE TABLE warna_sepatu (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_sepatu INT UNSIGNED NOT NULL,
  nama      VARCHAR(30)  NOT NULL,
  kode_hex  CHAR(7)      NOT NULL,
  foto      VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_warna_nama (id_sepatu, nama),
  CONSTRAINT fk_warna_sepatu FOREIGN KEY (id_sepatu)
    REFERENCES sepatu (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Satu baris = satu pesanan (satu nota) dari pembeli.
-- id_pelanggan terisi jika pembeli sedang masuk ke akunnya saat memesan.
CREATE TABLE pesanan (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_pelanggan INT UNSIGNED NULL,
  nama_pembeli VARCHAR(60)  NOT NULL,
  whatsapp     VARCHAR(13)  NOT NULL,
  total        INT UNSIGNED NOT NULL,                      -- jumlah semua subtotal
  status       VARCHAR(10)  NOT NULL DEFAULT 'Baru',       -- Baru, Diproses, Selesai
  dibuat_pada  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_pesanan_pelanggan (id_pelanggan),
  CONSTRAINT fk_pesanan_pelanggan FOREIGN KEY (id_pelanggan)
    REFERENCES pelanggan (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Satu baris = satu sepatu dengan satu warna dan satu ukuran di dalam pesanan.
-- nama_sepatu, warna, dan harga_satuan disalin saat memesan, jadi nota tetap utuh
-- walaupun sepatunya kemudian diubah atau dihapus pengelola.
CREATE TABLE pesanan_item (
  id           INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  id_pesanan   INT UNSIGNED     NOT NULL,
  id_sepatu    INT UNSIGNED     NULL,
  nama_sepatu  VARCHAR(60)      NOT NULL,
  warna        VARCHAR(30)      NOT NULL,
  ukuran       TINYINT UNSIGNED NOT NULL,
  jumlah       TINYINT UNSIGNED NOT NULL,                  -- 1 sampai 5 pasang
  harga_satuan INT UNSIGNED     NOT NULL,
  subtotal     INT UNSIGNED     NOT NULL,                  -- harga_satuan x jumlah
  PRIMARY KEY (id),
  KEY idx_item_pesanan (id_pesanan),
  KEY idx_item_sepatu (id_sepatu),
  CONSTRAINT fk_item_pesanan FOREIGN KEY (id_pesanan)
    REFERENCES pesanan (id) ON DELETE CASCADE,
  CONSTRAINT fk_item_sepatu FOREIGN KEY (id_sepatu)
    REFERENCES sepatu (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh. Harga adalah harga simulasi untuk tugas.
INSERT INTO sepatu (nama, pembuat, kategori, ukuran_min, ukuran_maks, harga, status, warna, kode_warna, foto, dibuat_pada) VALUES
('Sneakers Kanvas',    'Perajin Cibaduyut, Bandung', 'Sneakers', 39, 43, 185000, 'Tersedia',  'Merah',        '#AB494B', 'sneakers-kanvas-merah.jpg',      '2026-12-15 09:00:00'),
('Slip-on Suede',      'Perajin Pekalongan',         'Sneakers', 37, 42, 210000, 'Pre-order', 'Biru',         '#6C7A9B', 'slip-on-suede-biru.jpg',         '2026-12-14 09:00:00'),
('Sepatu Lari Ringan', 'Perajin Mojokerto',          'Olahraga', 38, 45, 275000, 'Tersedia',  'Abu-abu',      '#A9A7AA', 'sepatu-lari-ringan-abu-abu.jpg', '2026-12-13 09:00:00'),
('Sandal Tali Anyam',  'Perajin Tasikmalaya',        'Sandal',   36, 42,  95000, 'Pre-order', 'Krem',         '#C6B59A', 'sandal-tali-anyam-krem.jpg',     '2026-12-12 09:00:00'),
('Pantofel Kulit',     'Perajin Magetan',            'Formal',   38, 44, 350000, 'Tersedia',  'Hitam',        '#2B2B2B', 'pantofel-kulit-hitam.jpg',       '2026-12-11 09:00:00'),
('Loafer Suede',       'Perajin Cibaduyut, Bandung', 'Formal',   39, 44, 320000, 'Tersedia',  'Cokelat Bata', '#9C3314', 'loafer-suede-cokelat-bata.jpg',  '2026-12-10 09:00:00');

INSERT INTO warna_sepatu (id_sepatu, nama, kode_hex, foto) VALUES
((SELECT id FROM sepatu WHERE nama = 'Sneakers Kanvas'),    'Hitam',        '#262626', 'sneakers-kanvas-hitam.jpg'),
((SELECT id FROM sepatu WHERE nama = 'Sneakers Kanvas'),    'Biru Navy',    '#2E3B55', 'sneakers-kanvas-biru-navy.jpg'),
((SELECT id FROM sepatu WHERE nama = 'Slip-on Suede'),      'Abu-abu',      '#8C8F93', 'slip-on-suede-abu-abu.jpg'),
((SELECT id FROM sepatu WHERE nama = 'Slip-on Suede'),      'Cokelat',      '#7A5236', 'slip-on-suede-cokelat.jpg'),
((SELECT id FROM sepatu WHERE nama = 'Sepatu Lari Ringan'), 'Hitam',        '#262626', 'sepatu-lari-ringan-hitam.jpg'),
((SELECT id FROM sepatu WHERE nama = 'Sepatu Lari Ringan'), 'Biru Navy',    '#2E3B55', 'sepatu-lari-ringan-biru-navy.jpg'),
((SELECT id FROM sepatu WHERE nama = 'Sandal Tali Anyam'),  'Cokelat',      '#7A5236', 'sandal-tali-anyam-cokelat.jpg'),
((SELECT id FROM sepatu WHERE nama = 'Sandal Tali Anyam'),  'Hitam',        '#262626', 'sandal-tali-anyam-hitam.jpg'),
((SELECT id FROM sepatu WHERE nama = 'Pantofel Kulit'),     'Cokelat Tua',  '#4A3226', 'pantofel-kulit-cokelat-tua.jpg'),
((SELECT id FROM sepatu WHERE nama = 'Loafer Suede'),       'Biru Navy',    '#2E3B55', 'loafer-suede-biru-navy.jpg'),
((SELECT id FROM sepatu WHERE nama = 'Loafer Suede'),       'Hijau Zaitun', '#5D6538', 'loafer-suede-hijau-zaitun.jpg');
