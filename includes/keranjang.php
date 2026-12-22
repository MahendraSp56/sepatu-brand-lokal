<?php
// Keranjang disimpan di sesi sebagai daftar baris berkunci "idSepatu-idWarna-ukuran",
// misalnya "1-2-41" => ["id_sepatu" => 1, "id_warna" => 2, "ukuran" => 41, "jumlah" => 2].
// id_warna 0 berarti warna utama sepatu. Harga tidak disimpan di sesi:
// setiap kali dibaca, harga diambil lagi dari database.

// Mengembalikan isi keranjang lengkap dengan data sepatu, warna, subtotal, dan masalah tiap baris.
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
    $warnaLain = warnaLainUntuk($db, $daftarId);

    $hasil = [];
    foreach ($keranjang as $kunci => $b) {
        $s = $sepatu[(int) $b["id_sepatu"]] ?? null; // null jika sepatu sudah dihapus pengelola
        $warna = null;                               // null jika warnanya sudah dihapus pengelola
        if ($s) {
            foreach (daftarWarna($s, $warnaLain[(int) $s["id"]] ?? []) as $w) {
                if ($w["id"] === (int) ($b["id_warna"] ?? -1)) {
                    $warna = $w;
                }
            }
        }
        $ukuran = (int) $b["ukuran"];
        $jumlah = (int) $b["jumlah"];
        $hasil[] = [
            "kunci" => (string) $kunci,
            "sepatu" => $s,
            "warna" => $warna,
            "ukuran" => $ukuran,
            "jumlah" => $jumlah,
            "subtotal" => $s ? (int) $s["harga"] * $jumlah : 0,
            "masalah" => masalahBaris($s, $warna, $ukuran, $jumlah),
        ];
    }
    return $hasil;
}

// Teks masalah satu baris keranjang, atau "" jika baris itu boleh dipesan.
// Pengelola bisa mengubah ukuran, menghapus warna, atau menghapus sepatu setelah pembeli memasukkannya ke keranjang.
function masalahBaris(?array $sepatu, ?array $warna, int $ukuran, int $jumlah): string
{
    if ($sepatu === null) {
        return "Salah satu sepatu di keranjang sudah tidak dijual. Hapus dari keranjang.";
    }
    if ($warna === null) {
        return "Warna " . $sepatu["nama"] . " yang dipilih sudah tidak tersedia. Hapus, lalu pilih warna lain.";
    }
    if ($ukuran < (int) $sepatu["ukuran_min"] || $ukuran > (int) $sepatu["ukuran_maks"]) {
        return $sepatu["nama"] . " ukuran " . $ukuran . " tidak tersedia lagi. Pilih ukuran " . teksUkuran($sepatu) . ".";
    }
    if ($jumlah < 1 || $jumlah > JUMLAH_MAKS) {
        return "Jumlah " . $sepatu["nama"] . " harus 1 sampai " . JUMLAH_MAKS . " pasang.";
    }
    return "";
}
