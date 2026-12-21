-- Database Galeri Sepatu Lokal
-- Cara pakai di XAMPP: buka http://localhost/phpmyadmin, pilih tab Import,
-- pilih berkas ini, lalu klik Import (atau Go).
-- Mengimpor ulang berkas ini akan mengembalikan data contoh, akun admin, dan menghapus semua pesanan.

CREATE DATABASE IF NOT EXISTS galeri_sepatu
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE galeri_sepatu;

DROP TABLE IF EXISTS pesanan_item;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS sepatu;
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

-- Satu baris = satu model sepatu yang dijual.
CREATE TABLE sepatu (
  id          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(60)      NOT NULL,
  pembuat     VARCHAR(60)      NOT NULL,
  kategori    VARCHAR(20)      NOT NULL,             -- Sneakers, Formal, Sandal, Olahraga
  ukuran_min  TINYINT UNSIGNED NOT NULL,             -- 35 sampai 46
  ukuran_maks TINYINT UNSIGNED NOT NULL,             -- 35 sampai 46, tidak lebih kecil dari ukuran_min
  harga       INT UNSIGNED     NOT NULL,             -- rupiah, 10.000 sampai 5.000.000
  status      VARCHAR(10)      NOT NULL DEFAULT 'Tersedia',  -- Tersedia atau Pre-order
  foto        VARCHAR(100)     NOT NULL,             -- nama berkas di folder uploads
  dibuat_pada DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Satu baris = satu pesanan (satu nota) dari pembeli.
CREATE TABLE pesanan (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_pembeli VARCHAR(60)  NOT NULL,
  whatsapp     VARCHAR(13)  NOT NULL,
  total        INT UNSIGNED NOT NULL,                      -- jumlah semua subtotal
  status       VARCHAR(10)  NOT NULL DEFAULT 'Baru',       -- Baru, Diproses, Selesai
  dibuat_pada  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Satu baris = satu sepatu dengan satu ukuran di dalam pesanan.
-- nama_sepatu dan harga_satuan disalin saat memesan, jadi nota tetap utuh
-- walaupun sepatunya kemudian diubah atau dihapus pengelola.
CREATE TABLE pesanan_item (
  id           INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  id_pesanan   INT UNSIGNED     NOT NULL,
  id_sepatu    INT UNSIGNED     NULL,
  nama_sepatu  VARCHAR(60)      NOT NULL,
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
INSERT INTO sepatu (nama, pembuat, kategori, ukuran_min, ukuran_maks, harga, status, foto, dibuat_pada) VALUES
('Sneakers Kanvas',       'Perajin Cibaduyut, Bandung', 'Sneakers', 39, 43, 185000, 'Tersedia',  'sneakers-kanvas.jpg',       '2026-12-15 09:00:00'),
('Slip-on Suede Biru',    'Perajin Pekalongan',         'Sneakers', 37, 42, 210000, 'Pre-order', 'slip-on-suede-biru.jpg',    '2026-12-14 09:00:00'),
('Sepatu Lari Ringan',    'Perajin Mojokerto',          'Olahraga', 38, 45, 275000, 'Tersedia',  'sepatu-lari-ringan.jpg',    '2026-12-13 09:00:00'),
('Sandal Tali Anyam',     'Perajin Tasikmalaya',        'Sandal',   36, 42,  95000, 'Pre-order', 'sandal-tali-anyam.jpg',     '2026-12-12 09:00:00'),
('Pantofel Kulit Hitam',  'Perajin Magetan',            'Formal',   38, 44, 350000, 'Tersedia',  'pantofel-kulit-hitam.jpg',  '2026-12-11 09:00:00'),
('Loafer Suede Cokelat',  'Perajin Cibaduyut, Bandung', 'Formal',   39, 44, 320000, 'Tersedia',  'loafer-suede-cokelat.jpg',  '2026-12-10 09:00:00');
