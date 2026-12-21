<?php
// Keranjang disimpan di sesi sebagai daftar baris berkunci "idSepatu-ukuran",
// misalnya "1-41" => ["id_sepatu" => 1, "ukuran" => 41, "jumlah" => 2].
// Harga tidak disimpan di sesi: setiap kali dibaca, harga diambil lagi dari database.

// Mengembalikan isi keranjang lengkap dengan data sepatu, subtotal, dan masalah tiap baris.
function isiKeranjang(PDO $db): array
{
    $keranjang = $_SESSION["keranjang"] ?? [];
    if (!$keranjang) {
        return [];
    }

    $daftarId = array_values(array_unique(array_map(fn($b) => (int) $b["id_sepatu"], $keranjang)));
    $tanda = implode(", ", array_fill(0, count($daftarId), "?"));
    $stmt = $db->prepare("SELECT * FROM sepatu WHERE id IN ($tanda)");
    $stmt->execute($daftarId);
    $sepatu = [];
    foreach ($stmt->fetchAll() as $s) {
        $sepatu[(int) $s["id"]] = $s;
    }

    $hasil = [];
    foreach ($keranjang as $kunci => $b) {
        $s = $sepatu[(int) $b["id_sepatu"]] ?? null; // null jika sepatu sudah dihapus pengelola
        $ukuran = (int) $b["ukuran"];
        $jumlah = (int) $b["jumlah"];
        $hasil[] = [
            "kunci" => (string) $kunci,
            "sepatu" => $s,
            "ukuran" => $ukuran,
            "jumlah" => $jumlah,
            "subtotal" => $s ? (int) $s["harga"] * $jumlah : 0,
            "masalah" => masalahBaris($s, $ukuran, $jumlah),
        ];
    }
    return $hasil;
}

// Teks masalah satu baris keranjang, atau "" jika baris itu boleh dipesan.
// Pengelola bisa mengubah ukuran atau menghapus sepatu setelah pembeli memasukkannya ke keranjang.
function masalahBaris(?array $sepatu, int $ukuran, int $jumlah): string
{
    if ($sepatu === null) {
        return "Salah satu sepatu di keranjang sudah tidak dijual. Hapus dari keranjang.";
    }
    if ($ukuran < (int) $sepatu["ukuran_min"] || $ukuran > (int) $sepatu["ukuran_maks"]) {
        return $sepatu["nama"] . " ukuran " . $ukuran . " tidak tersedia lagi. Pilih ukuran " . teksUkuran($sepatu) . ".";
    }
    if ($jumlah < 1 || $jumlah > JUMLAH_MAKS) {
        return "Jumlah " . $sepatu["nama"] . " harus 1 sampai " . JUMLAH_MAKS . " pasang.";
    }
    return "";
}
