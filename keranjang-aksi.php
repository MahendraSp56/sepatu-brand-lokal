<?php
// Menambah, mengubah jumlah, atau menghapus sepatu di keranjang.
// Hanya menerima POST dari form di halaman detail dan halaman keranjang.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

// 1. Hanya menerima kiriman form (POST).
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan tombol di halaman detail sepatu atau halaman keranjang.");
}

$aksi = $_POST["aksi"] ?? "";
if (!is_string($aksi)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

$keranjang = $_SESSION["keranjang"] ?? [];
$errors = [];
$kembali = "keranjang.php";

if ($aksi === "tambah") {
    // 2. Ambil isian berdasarkan atribut name di form detail.php.
    $idSepatu = $_POST["id_sepatu"] ?? "";
    $ukuran = $_POST["ukuran"] ?? "";
    $jumlah = $_POST["jumlah"] ?? "";
    if (!is_string($idSepatu) || !is_string($ukuran) || !is_string($jumlah)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }

    // 3. Periksa isian. Rentang ukuran diambil dari database.
    $idSepatu = angka($idSepatu);
    $ukuran = angka($ukuran);
    $jumlah = angka($jumlah);
    $sepatu = false;
    if (is_int($idSepatu)) {
        $stmt = $db->prepare("SELECT * FROM sepatu WHERE id = ?");
        $stmt->execute([$idSepatu]);
        $sepatu = $stmt->fetch();
    }

    if (!$sepatu) {
        $errors[] = "Sepatu yang dipilih tidak ditemukan.";
    } else {
        $kembali = "detail.php?id=" . (int) $sepatu["id"];
        if (!is_int($ukuran) || $ukuran < (int) $sepatu["ukuran_min"] || $ukuran > (int) $sepatu["ukuran_maks"]) {
            $errors[] = "Ukuran tidak tersedia. Pilih ukuran " . teksUkuran($sepatu) . ".";
        }
    }
    if (!is_int($jumlah) || $jumlah < 1 || $jumlah > JUMLAH_MAKS) {
        $errors[] = "Jumlah harus 1 sampai " . JUMLAH_MAKS . " pasang.";
    }

    if (!$errors) {
        $kunci = $sepatu["id"] . "-" . $ukuran;
        $sudahAda = (int) ($keranjang[$kunci]["jumlah"] ?? 0);
        if ($sudahAda + $jumlah > JUMLAH_MAKS) {
            $errors[] = "Maksimal " . JUMLAH_MAKS . " pasang per ukuran. Keranjang sudah berisi "
                . $sudahAda . " pasang " . $sepatu["nama"] . " ukuran " . $ukuran . ".";
        } elseif ($sudahAda === 0 && count($keranjang) >= KERANJANG_MAKS_BARIS) {
            $errors[] = "Keranjang paling banyak berisi " . KERANJANG_MAKS_BARIS . " pilihan. Kirim pesanan ini dulu.";
        } else {
            $keranjang[$kunci] = ["id_sepatu" => (int) $sepatu["id"], "ukuran" => $ukuran, "jumlah" => $sudahAda + $jumlah];
            $_SESSION["keranjang"] = $keranjang;
            header("Location: keranjang.php?pesan=ditambah", true, 303);
            exit;
        }
    }
} elseif ($aksi === "ubah" || $aksi === "hapus") {
    $kunci = $_POST["kunci"] ?? "";
    if (!is_string($kunci)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }
    if (!isset($keranjang[$kunci])) {
        http_response_code(404);
        exit("Sepatu ini sudah tidak ada di keranjang.");
    }

    if ($aksi === "hapus") {
        unset($keranjang[$kunci]);
        $_SESSION["keranjang"] = $keranjang;
        header("Location: keranjang.php?pesan=dihapus", true, 303);
        exit;
    }

    $jumlah = $_POST["jumlah"] ?? "";
    $jumlah = is_string($jumlah) ? angka($jumlah) : false;
    if (!is_int($jumlah) || $jumlah < 1 || $jumlah > JUMLAH_MAKS) {
        $errors[] = "Jumlah harus 1 sampai " . JUMLAH_MAKS . " pasang. Untuk membatalkan, pakai tombol Hapus.";
    } else {
        $keranjang[$kunci]["jumlah"] = $jumlah;
        $_SESSION["keranjang"] = $keranjang;
        header("Location: keranjang.php?pesan=diubah", true, 303);
        exit;
    }
} else {
    http_response_code(400);
    exit("Aksi tidak dikenal.");
}

// 4. Ada isian yang salah: status 422 dan daftar perbaikan.
http_response_code(422);
$judul = "Periksa pilihan";
$aktif = "keranjang";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <div class="nota">
    <h1 class="halaman-judul">Periksa kembali pilihan</h1>
    <p><?= $aksi === "tambah" ? "Sepatu belum masuk keranjang" : "Jumlah belum diubah" ?> karena ada isian yang perlu diperbaiki:</p>
    <ul class="daftar-galat">
      <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
      <?php endforeach; ?>
    </ul>
    <a class="btn btn-kulit" href="<?= e($kembali) ?>">Kembali</a>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
