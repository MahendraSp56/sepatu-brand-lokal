<?php
// Pilihan dan batas aturan yang dipakai di banyak halaman.
const KATEGORI = ["Sneakers", "Formal", "Sandal", "Olahraga"];
const STATUS_SEPATU = ["Tersedia", "Pre-order"];
const STATUS_PESANAN = ["Baru", "Diproses", "Selesai"];
const UKURAN_TERKECIL = 35;
const UKURAN_TERBESAR = 46;
const HARGA_TERENDAH = 10000;
const HARGA_TERTINGGI = 5000000;
const JUMLAH_MAKS = 5;             // pasang per ukuran di keranjang
const KERANJANG_MAKS_BARIS = 10;   // sepatu-ukuran berbeda dalam satu keranjang
const FOTO_MAKS_BYTE = 2 * 1024 * 1024; // 2 MB

// Mengamankan teks sebelum dicetak ke HTML, sama seperti proses.php di buku tamu.
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

// 185000 menjadi "Rp185.000".
function rupiah(int $angka): string
{
    return "Rp" . number_format($angka, 0, ",", ".");
}

// Mengubah teks berisi angka menjadi bilangan bulat.
// Hasil false berarti isian bukan angka bulat. Nol tetap sah, jadi hasilnya
// diperiksa dengan is_int(), bukan dengan !$angka (materi minggu 14).
function angka($teks)
{
    if (!is_string($teks) || preg_match('/^[0-9]{1,9}$/', trim($teks)) !== 1) {
        return false;
    }
    return (int) trim($teks);
}

// Teks ukuran: "39–43", atau "40" bila sepatu hanya punya satu ukuran.
function teksUkuran(array $sepatu): string
{
    if ((int) $sepatu["ukuran_min"] === (int) $sepatu["ukuran_maks"]) {
        return (string) $sepatu["ukuran_min"];
    }
    return $sepatu["ukuran_min"] . "–" . $sepatu["ukuran_maks"];
}

// Nomor pesanan yang mudah dibaca: 7 menjadi "PSN-0007".
function nomorPesanan(int $id): string
{
    return sprintf("PSN-%04d", $id);
}

// Waktu dari database "2026-12-15 15:50:00" menjadi "15/12/2026 15.50".
function teksWaktu(string $waktu): string
{
    return date("d/m/Y H.i", strtotime($waktu));
}

// Nomor 081234567890 menjadi tautan https://wa.me/6281234567890.
function tautanWhatsApp(string $nomor): string
{
    return "https://wa.me/" . preg_replace('/^0/', '62', $nomor);
}

// Menghapus berkas foto dari folder uploads.
function hapusFoto(string $namaBerkas): void
{
    $lokasi = __DIR__ . "/../uploads/" . basename($namaBerkas);
    if ($namaBerkas !== "" && is_file($lokasi)) {
        unlink($lokasi);
    }
}
