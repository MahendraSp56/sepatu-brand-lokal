<?php
// Pilihan dan batas aturan yang dipakai di banyak halaman.
const KATEGORI = ["Sneakers", "Formal", "Sandal", "Olahraga"];
const STATUS_SEPATU = ["Tersedia", "Pre-order"];
const STATUS_PESANAN = ["Baru", "Diproses", "Selesai"];
const JENIS_KELAMIN = ["Laki-laki", "Perempuan"];
const UKURAN_TERKECIL = 35;
const UKURAN_TERBESAR = 46;
const HARGA_TERENDAH = 10000;
const HARGA_TERTINGGI = 5000000;
const JUMLAH_MAKS = 5;             // pasang per warna dan ukuran di keranjang
const KERANJANG_MAKS_BARIS = 10;   // pilihan sepatu-warna-ukuran berbeda dalam satu keranjang
const FOTO_MAKS_BYTE = 2 * 1024 * 1024; // 2 MB
const WARNA_LAIN_MAKS = 5;         // warna tambahan per sepatu, di luar warna utama
const PASSWORD_MIN = 8;

// Urutan katalog yang bisa dipilih di halaman Pengaturan: kunci => [teks, ORDER BY].
// Teks ORDER BY hanya diambil dari daftar ini, tidak pernah dari isian pengguna.
const URUTAN_KATALOG = [
    "terbaru" => ["Terbaru", "dibuat_pada DESC, id DESC"],
    "termurah" => ["Harga termurah", "harga ASC, id DESC"],
    "termahal" => ["Harga termahal", "harga DESC, id DESC"],
    "nama" => ["Nama A–Z", "nama ASC, id DESC"],
];
const COOKIE_PENGATURAN = "gs_pengaturan";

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

// Kode warna "#ab494b" menjadi "#AB494B". Hasil false berarti bukan kode warna 6 digit.
function kodeWarna($teks)
{
    if (!is_string($teks) || preg_match('/^#[0-9a-fA-F]{6}$/', trim($teks)) !== 1) {
        return false;
    }
    return strtoupper(trim($teks));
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

// Tanggal "2004-05-17" menjadi "17/05/2004".
function teksTanggal(?string $tanggal): string
{
    return $tanggal ? date("d/m/Y", strtotime($tanggal)) : "";
}

// Nomor 081234567890 menjadi tautan https://wa.me/6281234567890.
function tautanWhatsApp(string $nomor): string
{
    return "https://wa.me/" . preg_replace('/^0/', '62', $nomor);
}

// Nomor 081234567890 ditulis "0812-3456-7890" supaya mudah dibaca.
function teksNomor(string $nomor): string
{
    return trim(chunk_split($nomor, 4, "-"), "-");
}

// Menghapus berkas foto dari folder uploads.
function hapusFoto(string $namaBerkas): void
{
    $lokasi = __DIR__ . "/../uploads/" . basename($namaBerkas);
    if ($namaBerkas !== "" && is_file($lokasi)) {
        unlink($lokasi);
    }
}

// Memeriksa foto dari form tambah sepatu atau tambah warna.
// Mengembalikan ekstensi "jpg"/"png" jika ada foto yang sah, atau "" jika tidak ada foto
// atau fotonya ditolak (pesan penolakan ditambahkan ke $errors).
function periksaFoto($foto, bool $wajib, string $pesanWajib, array &$errors): string
{
    $adaFoto = is_array($foto) && is_int($foto["error"] ?? null) && $foto["error"] !== UPLOAD_ERR_NO_FILE;
    if (!$adaFoto) {
        if ($wajib) {
            $errors[] = $pesanWajib;
        }
        return "";
    }
    if ($foto["error"] === UPLOAD_ERR_INI_SIZE || $foto["error"] === UPLOAD_ERR_FORM_SIZE ||
        $foto["size"] > FOTO_MAKS_BYTE) {
        $errors[] = "Ukuran foto maksimal 2 MB.";
        return "";
    }
    if ($foto["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "Foto gagal diunggah. Pilih ulang fotonya.";
        return "";
    }
    // Jenis berkas dicek dari isinya, bukan dari nama berkas.
    // getimagesize() mengembalikan false jika berkas bukan gambar.
    $infoGambar = @getimagesize($foto["tmp_name"]);
    $jenis = $infoGambar["mime"] ?? "";
    $daftarJenis = ["image/jpeg" => "jpg", "image/png" => "png"];
    if (!isset($daftarJenis[$jenis])) {
        $errors[] = "Foto harus berformat JPG atau PNG.";
        return "";
    }
    return $daftarJenis[$jenis];
}

// Memindahkan foto yang sudah diperiksa ke folder uploads dengan nama acak.
// Mengembalikan nama berkas baru, atau "" jika gagal disimpan.
function simpanFoto(array $foto, string $ekstensi): string
{
    $namaFoto = "sepatu-" . bin2hex(random_bytes(6)) . "." . $ekstensi;
    if (!move_uploaded_file($foto["tmp_name"], __DIR__ . "/../uploads/" . $namaFoto)) {
        return "";
    }
    return $namaFoto;
}

// Warna lain untuk beberapa sepatu sekaligus: [id_sepatu => [baris warna_sepatu, ...]].
function warnaLainUntuk(PDO $db, array $daftarId): array
{
    $daftarId = array_values(array_unique(array_map("intval", $daftarId)));
    if (!$daftarId) {
        return [];
    }
    $tanda = implode(", ", array_fill(0, count($daftarId), "?"));
    $stmt = $db->prepare("SELECT * FROM warna_sepatu WHERE id_sepatu IN ($tanda) ORDER BY id");
    $stmt->execute($daftarId);
    $hasil = [];
    foreach ($stmt->fetchAll() as $w) {
        $hasil[(int) $w["id_sepatu"]][] = $w;
    }
    return $hasil;
}

// Semua pilihan warna satu sepatu. Warna utama memakai id 0 dan foto sampul,
// lalu diikuti warna lain dari tabel warna_sepatu.
function daftarWarna(array $sepatu, array $warnaLain): array
{
    $daftar = [[
        "id" => 0, "nama" => $sepatu["warna"], "kode_hex" => $sepatu["kode_warna"], "foto" => $sepatu["foto"],
    ]];
    foreach ($warnaLain as $w) {
        $daftar[] = ["id" => (int) $w["id"], "nama" => $w["nama"], "kode_hex" => $w["kode_hex"], "foto" => $w["foto"]];
    }
    return $daftar;
}

// Pengaturan pembeli dari cookie. Nilai yang tidak dikenal diganti nilai bawaan.
function pengaturan(): array
{
    $hasil = ["urutan" => "terbaru", "sembunyikan_po" => false, "ukuran_favorit" => 0];
    $teks = $_COOKIE[COOKIE_PENGATURAN] ?? "";
    $data = is_string($teks) ? json_decode($teks, true) : null;
    if (!is_array($data)) {
        return $hasil;
    }
    if (is_string($data["urutan"] ?? null) && isset(URUTAN_KATALOG[$data["urutan"]])) {
        $hasil["urutan"] = $data["urutan"];
    }
    $hasil["sembunyikan_po"] = ($data["sembunyikan_po"] ?? false) === true;
    $ukuran = $data["ukuran_favorit"] ?? 0;
    if (is_int($ukuran) && $ukuran >= UKURAN_TERKECIL && $ukuran <= UKURAN_TERBESAR) {
        $hasil["ukuran_favorit"] = $ukuran;
    }
    return $hasil;
}

// Alamat folder web ini, misalnya "/galeri-sepatu/", untuk path cookie pengaturan.
function folderWeb(): string
{
    $folder = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "/"));
    return rtrim($folder, "/") . "/";
}

// Memeriksa isian data diri dari form daftar dan form profil.
// Mengembalikan data yang sudah dirapikan; kesalahan ditambahkan ke $errors.
function periksaDataDiri(array $isian, array &$errors): array
{
    $data = [];
    foreach (["nama", "email", "whatsapp", "jenis_kelamin", "tanggal_lahir", "alamat", "kota", "kode_pos"] as $kunci) {
        $nilai = $isian[$kunci] ?? "";
        if (!is_string($nilai)) {
            http_response_code(400);
            exit("Semua isian harus berupa teks.");
        }
        $data[$kunci] = trim($nilai);
    }
    $data["email"] = strtolower($data["email"]);

    if ($data["nama"] === "" || mb_strlen($data["nama"], "UTF-8") > 60) {
        $errors[] = "Nama wajib diisi, maksimal 60 karakter.";
    }
    if (strlen($data["email"]) > 100 || filter_var($data["email"], FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = "Tulis email yang benar, misalnya nama@gmail.com.";
    }
    if (preg_match('/^[0-9]{10,13}$/', $data["whatsapp"]) !== 1) {
        $errors[] = "Nomor WhatsApp harus 10–13 angka.";
    }
    if ($data["jenis_kelamin"] !== "" && !in_array($data["jenis_kelamin"], JENIS_KELAMIN, true)) {
        $errors[] = "Pilih jenis kelamin dari daftar.";
    }
    if ($data["tanggal_lahir"] !== "") {
        $tanggal = DateTime::createFromFormat("!Y-m-d", $data["tanggal_lahir"]);
        if (!$tanggal || $tanggal->format("Y-m-d") !== $data["tanggal_lahir"] ||
            $data["tanggal_lahir"] < "1900-01-01" || $data["tanggal_lahir"] >= date("Y-m-d")) {
            $errors[] = "Tanggal lahir tidak valid.";
        }
    }
    if (mb_strlen($data["alamat"], "UTF-8") > 200) {
        $errors[] = "Alamat maksimal 200 karakter.";
    }
    if (mb_strlen($data["kota"], "UTF-8") > 60) {
        $errors[] = "Kota maksimal 60 karakter.";
    }
    if ($data["kode_pos"] !== "" && preg_match('/^[0-9]{5}$/', $data["kode_pos"]) !== 1) {
        $errors[] = "Kode pos harus 5 angka.";
    }
    return $data;
}
