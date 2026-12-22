<?php
// Detail satu sepatu dan form pilih warna serta ukuran. Isian form dikirim ke keranjang-aksi.php dengan metode POST.
// Warna awal bisa dipilih lewat alamat, misalnya detail.php?id=1&warna=2. Tanpa ?warna= yang tampil warna utama.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

$id = angka($_GET["id"] ?? "");
$sepatu = false;
if (is_int($id)) {
    $stmt = $db->prepare("SELECT * FROM sepatu WHERE id = ?");
    $stmt->execute([$id]);
    $sepatu = $stmt->fetch();
}

$aktif = "katalog";
if (!$sepatu) {
    http_response_code(404);
    $judul = "Sepatu tidak ditemukan";
    require __DIR__ . "/includes/header.php";
    ?>
    <div class="container">
      <h1 class="halaman-judul">Sepatu tidak ditemukan</h1>
      <p>Sepatu ini mungkin sudah tidak dijual.</p>
      <a class="btn btn-kulit" href="katalog.php">Kembali ke katalog</a>
    </div>
    <?php
    require __DIR__ . "/includes/footer.php";
    exit;
}

$pilihanWarna = daftarWarna($sepatu, warnaLainUntuk($db, [$sepatu["id"]])[(int) $sepatu["id"]] ?? []);
$warnaDipilih = $pilihanWarna[0];
$idWarnaAlamat = angka($_GET["warna"] ?? "");
foreach ($pilihanWarna as $w) {
    if ($w["id"] === $idWarnaAlamat) {
        $warnaDipilih = $w;
    }
}

$min = (int) $sepatu["ukuran_min"];
$maks = (int) $sepatu["ukuran_maks"];
$harga = (int) $sepatu["harga"];
// Ukuran favorit dari halaman Pengaturan langsung terpilih jika tersedia untuk sepatu ini.
$ukuranFavorit = pengaturan()["ukuran_favorit"];
$judul = $sepatu["nama"];
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <nav aria-label="Lokasi halaman">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="katalog.php">Katalog</a></li>
      <li class="breadcrumb-item"><a href="katalog.php?kategori=<?= urlencode($sepatu["kategori"]) ?>"><?= e($sepatu["kategori"]) ?></a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= e($sepatu["nama"]) ?></li>
    </ol>
  </nav>

  <div class="row g-4 g-lg-5">
    <div class="col-lg-6">
      <img id="foto-sepatu" class="detail-foto" src="uploads/<?= e($warnaDipilih["foto"]) ?>"
           alt="<?= e($sepatu["nama"] . " warna " . $warnaDipilih["nama"]) ?>" width="800" height="600">
    </div>

    <div class="col-lg-6">
      <p class="kartu-pembuat mb-1"><?= e($sepatu["pembuat"]) ?></p>
      <h1 class="detail-nama"><?= e($sepatu["nama"]) ?></h1>
      <p class="detail-harga"><?= rupiah($harga) ?> <span class="satuan">per pasang</span></p>
      <p class="mb-2">
        <span class="status <?= $sepatu["status"] === "Tersedia" ? "status-tersedia" : "status-preorder" ?>"><?= e($sepatu["status"]) ?></span>
        <span class="text-secondary ms-2">Kategori <?= e($sepatu["kategori"]) ?></span>
      </p>
      <?php if ($sepatu["status"] === "Pre-order"): ?>
        <p class="small text-secondary">Pre-order: sepatu dibuat setelah pesanan dikonfirmasi penjual.</p>
      <?php endif; ?>

      <form class="form-pesan" action="keranjang-aksi.php" method="post" data-harga="<?= $harga ?>">
        <input type="hidden" name="aksi" value="tambah">
        <input type="hidden" name="id_sepatu" value="<?= (int) $sepatu["id"] ?>">

        <fieldset class="mb-3">
          <legend class="form-label">Warna: <span id="nama-warna" class="fw-normal"><?= e($warnaDipilih["nama"]) ?></span></legend>
          <div class="pilihan-warna">
            <?php foreach ($pilihanWarna as $w): ?>
              <input class="btn-check" type="radio" name="id_warna" id="warna-<?= $w["id"] ?>" value="<?= $w["id"] ?>"
                     data-foto="uploads/<?= e($w["foto"]) ?>" data-nama="<?= e($w["nama"]) ?>"
                     <?= $w["id"] === $warnaDipilih["id"] ? "checked" : "" ?> required>
              <label class="warna-chip" for="warna-<?= $w["id"] ?>">
                <span class="warna-bulat" style="--warna: <?= e($w["kode_hex"]) ?>" aria-hidden="true"></span><?= e($w["nama"]) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <fieldset class="mb-3">
          <legend class="form-label">Ukuran <span class="text-secondary fw-normal">(tersedia <?= e(teksUkuran($sepatu)) ?>)</span></legend>
          <div class="penggaris">
            <?php for ($u = UKURAN_TERKECIL; $u <= UKURAN_TERBESAR; $u++): ?>
              <?php $ada = $u >= $min && $u <= $maks; ?>
              <input class="btn-check" type="radio" name="ukuran" id="ukuran-<?= $u ?>" value="<?= $u ?>"
                     <?= $ada ? "required" : "disabled" ?><?= $ada && $u === $ukuranFavorit ? " checked" : "" ?>>
              <label class="ukuran-chip" for="ukuran-<?= $u ?>"><?= $u ?></label>
            <?php endfor; ?>
          </div>
          <?php if ($ukuranFavorit >= $min && $ukuranFavorit <= $maks): ?>
            <p class="small text-secondary mt-2 mb-0">Ukuran <?= $ukuranFavorit ?> terpilih dari ukuran favorit di Pengaturan.</p>
          <?php endif; ?>
        </fieldset>

        <div class="row g-3">
          <div class="col-sm-4">
            <label class="form-label" for="jumlah">Jumlah pasang</label>
            <input class="form-control" id="jumlah" name="jumlah" type="number" min="1" max="<?= JUMLAH_MAKS ?>" value="1" required>
          </div>
        </div>

        <div class="pratinjau">
          <span>Perkiraan subtotal</span>
          <output id="pratinjau-total" for="jumlah" aria-live="polite"><?= rupiah($harga) ?></output>
        </div>
        <button class="btn btn-kulit btn-lg w-100" type="submit">Masukkan keranjang</button>
        <p class="small text-secondary mt-2 mb-0">Nama dan nomor WhatsApp diisi di halaman Keranjang. Server menghitung ulang total saat pesanan dikirim.</p>
      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
