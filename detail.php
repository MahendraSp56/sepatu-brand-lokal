<?php
// Detail satu sepatu dan form pesanan. Isian form dikirim ke pesan.php dengan metode POST.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";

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
      <p>Sepatu ini mungkin sudah dihapus pengelola.</p>
      <a class="btn btn-kulit" href="katalog.php">Kembali ke katalog</a>
    </div>
    <?php
    require __DIR__ . "/includes/footer.php";
    exit;
}

$min = (int) $sepatu["ukuran_min"];
$maks = (int) $sepatu["ukuran_maks"];
$harga = (int) $sepatu["harga"];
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
      <img class="detail-foto" src="uploads/<?= e($sepatu["foto"]) ?>" alt="<?= e($sepatu["nama"]) ?>" width="800" height="600">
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

      <form class="form-pesan" action="pesan.php" method="post" data-harga="<?= $harga ?>">
        <input type="hidden" name="id_sepatu" value="<?= (int) $sepatu["id"] ?>">

        <fieldset class="mb-3">
          <legend class="form-label">Ukuran <span class="text-secondary fw-normal">(tersedia <?= e(teksUkuran($sepatu)) ?>)</span></legend>
          <div class="penggaris">
            <?php for ($u = UKURAN_TERKECIL; $u <= UKURAN_TERBESAR; $u++): ?>
              <?php $ada = $u >= $min && $u <= $maks; ?>
              <input class="btn-check" type="radio" name="ukuran" id="ukuran-<?= $u ?>" value="<?= $u ?>" <?= $ada ? "required" : "disabled" ?>>
              <label class="ukuran-chip" for="ukuran-<?= $u ?>"><?= $u ?></label>
            <?php endfor; ?>
          </div>
        </fieldset>

        <div class="row g-3">
          <div class="col-sm-4">
            <label class="form-label" for="jumlah">Jumlah pasang</label>
            <input class="form-control" id="jumlah" name="jumlah" type="number" min="1" max="<?= JUMLAH_MAKS ?>" value="1" required>
          </div>
          <div class="col-sm-8">
            <label class="form-label" for="nama">Nama pemesan</label>
            <input class="form-control" id="nama" name="nama" type="text" maxlength="60" required autocomplete="name">
          </div>
          <div class="col-12">
            <label class="form-label" for="whatsapp">Nomor WhatsApp</label>
            <input class="form-control" id="whatsapp" name="whatsapp" type="tel" inputmode="numeric"
                   pattern="[0-9]{10,13}" minlength="10" maxlength="13" required autocomplete="tel" aria-describedby="bantuan-wa">
            <div id="bantuan-wa" class="form-text">10–13 angka tanpa spasi, misalnya 081234567890.</div>
          </div>
        </div>

        <div class="pratinjau">
          <span>Perkiraan total</span>
          <output id="pratinjau-total" for="jumlah" aria-live="polite"><?= rupiah($harga) ?></output>
        </div>
        <button class="btn btn-kulit btn-lg w-100" type="submit">Pesan sekarang</button>
        <p class="small text-secondary mt-2 mb-0">Total akhir dihitung ulang oleh server saat pesanan dikirim.</p>
      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
