<?php
// Menerima pesanan dari form di detail.php, memeriksa ulang, menghitung total,
// menyimpan ke tabel pesanan, lalu membalas dengan nota.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";

// 1. Hanya menerima kiriman form (POST).
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form pesanan di halaman detail sepatu.");
}

// 2. Ambil isian berdasarkan atribut name di form.
$idSepatu = $_POST["id_sepatu"] ?? "";
$nama = $_POST["nama"] ?? "";
$whatsapp = $_POST["whatsapp"] ?? "";
$ukuran = $_POST["ukuran"] ?? "";
$jumlah = $_POST["jumlah"] ?? "";

if (!is_string($idSepatu) || !is_string($nama) || !is_string($whatsapp) ||
    !is_string($ukuran) || !is_string($jumlah)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

// 3. Rapikan dan periksa setiap isian. Kesalahan dikumpulkan di $errors.
$nama = trim($nama);
$whatsapp = trim($whatsapp);
$idSepatu = angka($idSepatu);
$ukuran = angka($ukuran);
$jumlah = angka($jumlah);
$errors = [];

// Harga diambil dari database, bukan dari browser, supaya tidak bisa diubah pembeli.
$sepatu = false;
if (is_int($idSepatu)) {
    $stmt = $db->prepare("SELECT * FROM sepatu WHERE id = ?");
    $stmt->execute([$idSepatu]);
    $sepatu = $stmt->fetch();
}
if (!$sepatu) {
    $errors[] = "Sepatu yang dipesan tidak ditemukan.";
}
if ($nama === "" || mb_strlen($nama, "UTF-8") > 60) {
    $errors[] = "Nama wajib diisi, maksimal 60 karakter.";
}
if (preg_match('/^[0-9]{10,13}$/', $whatsapp) !== 1) {
    $errors[] = "Nomor WhatsApp harus 10–13 angka.";
}
if ($sepatu && (!is_int($ukuran) || $ukuran < (int) $sepatu["ukuran_min"] || $ukuran > (int) $sepatu["ukuran_maks"])) {
    $errors[] = "Ukuran tidak tersedia. Pilih ukuran " . teksUkuran($sepatu) . ".";
}
if (!is_int($jumlah) || $jumlah < 1 || $jumlah > JUMLAH_MAKS) {
    $errors[] = "Jumlah harus 1 sampai " . JUMLAH_MAKS . " pasang.";
}

// 4. Gagal: status 422. Lolos: hitung total, simpan, lalu tampilkan nota.
if ($errors) {
    http_response_code(422);
} else {
    $hargaSatuan = (int) $sepatu["harga"];
    $total = $hargaSatuan * $jumlah; // aturan utama: total = harga × jumlah

    $stmt = $db->prepare(
        "INSERT INTO pesanan (id_sepatu, nama_sepatu, nama_pembeli, whatsapp, ukuran, jumlah, harga_satuan, total)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$sepatu["id"], $sepatu["nama"], $nama, $whatsapp, $ukuran, $jumlah, $hargaSatuan, $total]);

    $stmt = $db->prepare("SELECT * FROM pesanan WHERE id = ?");
    $stmt->execute([(int) $db->lastInsertId()]);
    $pesanan = $stmt->fetch();
}

$judul = $errors ? "Periksa pesanan" : "Nota " . nomorPesanan((int) $pesanan["id"]);
$aktif = "katalog";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <div class="nota">
    <?php if ($errors): ?>
      <h1 class="halaman-judul">Periksa kembali pesanan</h1>
      <p>Pesanan belum dikirim karena ada isian yang perlu diperbaiki:</p>
      <ul class="daftar-galat">
        <?php foreach ($errors as $error): ?>
          <li><?= e($error) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($sepatu): ?>
        <a class="btn btn-kulit" href="detail.php?id=<?= (int) $sepatu["id"] ?>">Kembali ke form pesanan</a>
      <?php else: ?>
        <a class="btn btn-kulit" href="katalog.php">Kembali ke katalog</a>
      <?php endif; ?>
    <?php else: ?>
      <p class="nota-status">Pesanan diterima</p>
      <h1 class="halaman-judul">Nota <?= e(nomorPesanan((int) $pesanan["id"])) ?></h1>
      <p>Terima kasih, <?= e($pesanan["nama_pembeli"]) ?>. Penjual akan menghubungi <?= e($pesanan["whatsapp"]) ?> lewat WhatsApp untuk konfirmasi dan pembayaran.</p>
      <table class="table nota-tabel">
        <tbody>
          <tr><th scope="row">Sepatu</th><td><?= e($pesanan["nama_sepatu"]) ?></td></tr>
          <tr><th scope="row">Pembuat</th><td><?= e($sepatu["pembuat"]) ?></td></tr>
          <tr><th scope="row">Ukuran</th><td><?= (int) $pesanan["ukuran"] ?></td></tr>
          <tr><th scope="row">Jumlah</th><td><?= (int) $pesanan["jumlah"] ?> pasang</td></tr>
          <tr><th scope="row">Harga satuan</th><td><?= rupiah((int) $pesanan["harga_satuan"]) ?></td></tr>
          <tr class="nota-total"><th scope="row">Total</th><td><?= rupiah((int) $pesanan["total"]) ?></td></tr>
        </tbody>
      </table>
      <p class="small text-secondary">Dicatat <?= e(teksWaktu($pesanan["dibuat_pada"])) ?>, status <?= e($pesanan["status"]) ?>.</p>
      <a class="btn btn-kulit" href="katalog.php">Lihat sepatu lain</a>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
