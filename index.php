<?php
// Beranda: pengantar, sepatu terbaru sebagai unggulan, kategori, sepatu baru masuk, dan cara memesan.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

$terbaru = $db->query("SELECT * FROM sepatu ORDER BY dibuat_pada DESC, id DESC LIMIT 4")->fetchAll();
$unggulan = $terbaru[0] ?? null;
$warnaSepatu = warnaLainUntuk($db, array_column($terbaru, "id"));

// Jumlah model per kategori untuk kotak kategori.
$jumlahKategori = array_fill_keys(KATEGORI, 0);
foreach ($db->query("SELECT kategori, COUNT(*) AS jumlah FROM sepatu GROUP BY kategori") as $baris) {
    if (isset($jumlahKategori[$baris["kategori"]])) {
        $jumlahKategori[$baris["kategori"]] = (int) $baris["jumlah"];
    }
}

$judul = "Beranda";
$aktif = "beranda";
require __DIR__ . "/includes/header.php";
?>
<section class="container hero">
  <div class="row g-4 g-lg-5 align-items-center">
    <div class="col-lg-6">
      <h1 class="hero-judul">Sepatu buatan perajin lokal, dijual langsung dari bengkelnya.</h1>
      <p class="hero-teks">Pilih model dan warna, cek ukuran yang tersedia, lalu kirim pesanan. Penjual menghubungi Anda lewat WhatsApp untuk konfirmasi dan pembayaran.</p>
      <a class="btn btn-kulit btn-lg" href="katalog.php">Lihat katalog</a>
    </div>
    <div class="col-lg-6">
      <?php if ($unggulan): ?>
        <?php
        $min = (int) $unggulan["ukuran_min"];
        $maks = (int) $unggulan["ukuran_maks"];
        $warnaUnggulan = daftarWarna($unggulan, $warnaSepatu[(int) $unggulan["id"]] ?? []);
        ?>
        <a class="label-kotak" href="detail.php?id=<?= (int) $unggulan["id"] ?>">
          <img src="uploads/<?= e($unggulan["foto"]) ?>" alt="<?= e($unggulan["nama"]) ?>" width="800" height="600">
          <div class="label-isi">
            <dl class="label-data">
              <dt>Model</dt><dd class="label-model"><?= e($unggulan["nama"]) ?></dd>
              <dt>Pembuat</dt><dd><?= e($unggulan["pembuat"]) ?></dd>
              <dt>Harga</dt><dd><?= rupiah((int) $unggulan["harga"]) ?></dd>
              <dt>Warna</dt><dd><?= e(implode(", ", array_column($warnaUnggulan, "nama"))) ?></dd>
            </dl>
            <div class="label-ukuran" aria-label="Ukuran tersedia <?= e(teksUkuran($unggulan)) ?>">
              <?php for ($u = UKURAN_TERKECIL; $u <= UKURAN_TERBESAR; $u++): ?>
                <span<?= $u >= $min && $u <= $maks ? ' class="ada"' : "" ?>><?= $u ?></span>
              <?php endfor; ?>
            </div>
          </div>
        </a>
      <?php else: ?>
        <div class="kosong">Belum ada sepatu di galeri. Koleksi baru segera hadir.</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="container blok">
  <h2 class="blok-judul">Pilih kategori</h2>
  <div class="row g-3">
    <?php foreach ($jumlahKategori as $namaKategori => $jumlah): ?>
      <div class="col-6 col-md-3">
        <a class="kategori-kotak" href="katalog.php?kategori=<?= urlencode($namaKategori) ?>">
          <span class="kategori-nama"><?= e($namaKategori) ?></span>
          <span class="kategori-jumlah"><?= $jumlah ?> model</span>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php if ($terbaru): ?>
<section class="container blok">
  <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3">
    <h2 class="blok-judul mb-0">Baru masuk</h2>
    <a href="katalog.php">Lihat semua sepatu</a>
  </div>
  <div class="row g-3 g-lg-4">
    <?php foreach ($terbaru as $s): ?>
      <div class="col-12 col-sm-6 col-lg-3"><?php include __DIR__ . "/includes/kartu.php"; ?></div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="container blok">
  <h2 class="blok-judul">Cara memesan</h2>
  <ol class="langkah">
    <li><strong>Pilih warna dan ukuran.</strong> Foto berganti sesuai warna yang dipilih, dan hanya ukuran yang tersedia yang bisa dimasukkan ke keranjang.</li>
    <li><strong>Buka keranjang.</strong> Atur jumlah tiap sepatu, lalu isi nama dan nomor WhatsApp. Jika sudah masuk ke akun, data ini terisi otomatis.</li>
    <li><strong>Tunggu kabar dari penjual.</strong> Penjual menghubungi lewat WhatsApp untuk pembayaran dan pengiriman.</li>
  </ol>
</section>
<?php require __DIR__ . "/includes/footer.php"; ?>
