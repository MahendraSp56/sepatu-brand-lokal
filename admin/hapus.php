<?php
// Menghapus satu sepatu beserta fotonya. Hanya menerima POST dari tombol Hapus.
require __DIR__ . "/../includes/koneksi.php";
require __DIR__ . "/../includes/fungsi.php";
require __DIR__ . "/../includes/sesi.php";
wajibMasuk();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan tombol Hapus di halaman pengelola.");
}

$id = angka($_POST["id"] ?? "");
if (!is_int($id)) {
    http_response_code(400);
    exit("ID sepatu tidak valid.");
}

$stmt = $db->prepare("SELECT foto FROM sepatu WHERE id = ?");
$stmt->execute([$id]);
$sepatu = $stmt->fetch();
if (!$sepatu) {
    http_response_code(404);
    exit("Sepatu tidak ditemukan.");
}

// Pesanan lama tetap tersimpan: id_sepatu di pesanan_item menjadi NULL, nama dan harga sudah disalin di nota.
$db->prepare("DELETE FROM sepatu WHERE id = ?")->execute([$id]);
hapusFoto($sepatu["foto"]);

header("Location: index.php?pesan=dihapus", true, 303);
exit;
