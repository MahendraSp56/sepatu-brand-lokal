<?php
// Halaman pengelola: daftar semua sepatu dengan tombol tambah, ubah, warna, dan hapus.
require __DIR__ . "/../includes/koneksi.php";
require __DIR__ . "/../includes/fungsi.php";
require __DIR__ . "/../includes/sesi.php";
wajibMasuk();

$daftar = $db->query("SELECT * FROM sepatu ORDER BY dibuat_pada DESC, id DESC")->fetchAll();
$warnaSepatu = warnaLainUntuk($db, array_column($daftar, "id"));

// Pesan singkat setelah tambah, ubah, atau hapus (dikirim lewat alamat ?pesan=...).
$pesanInfo = [
    "ditambah" => "Sepatu baru ditambahkan. Tambahkan warna lain lewat tombol Warna.",
    "diubah" => "Perubahan disimpan.",
    "dihapus" => "Sepatu dihapus.",
];
$kode = $_GET["pesan"] ?? "";
$info = is_string($kode) ? ($pesanInfo[$kode] ?? "") : "";

$judul = "Data sepatu";
$aktif = "pengaturan";
$base = "../";
$subAktif = "sepatu";
require __DIR__ . "/../includes/header.php";
?>
<div class="container">
  <?php require __DIR__ . "/../includes/nav-pengelola.php"; ?>

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="halaman-judul mb-0">Data sepatu</h1>
    <a class="btn btn-kulit" href="form.php">Tambah sepatu</a>
  </div>

  <?php if ($info !== ""): ?>
    <div class="alert alert-success" role="status"><?= e($info) ?></div>
  <?php endif; ?>

  <?php if (!$daftar): ?>
    <div class="kosong">
      <p class="mb-2">Belum ada sepatu di galeri.</p>
      <a href="form.php">Tambah sepatu pertama</a>
    </div>
  <?php else: ?>
    <div class="table-responsive tabel-wadah">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th scope="col" class="ps-3">Sepatu</th>
            <th scope="col">Kategori</th>
            <th scope="col">Ukuran</th>
            <th scope="col">Warna</th>
            <th scope="col" class="text-end">Harga</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-end pe-3">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($daftar as $s): ?>
            <?php $pilihanWarna = daftarWarna($s, $warnaSepatu[(int) $s["id"]] ?? []); ?>
            <tr>
              <td class="ps-3">
                <div class="d-flex align-items-center gap-3">
                  <img class="thumb" src="../uploads/<?= e($s["foto"]) ?>" alt="" width="72" height="54">
                  <div>
                    <div class="fw-semibold"><?= e($s["nama"]) ?></div>
                    <div class="small text-secondary"><?= e($s["pembuat"]) ?></div>
                  </div>
                </div>
              </td>
              <td><?= e($s["kategori"]) ?></td>
              <td><?= e(teksUkuran($s)) ?></td>
              <td>
                <span class="titik-warna" aria-hidden="true">
                  <?php foreach ($pilihanWarna as $w): ?><span style="--warna: <?= e($w["kode_hex"]) ?>"></span><?php endforeach; ?>
                </span>
                <span class="small"><?= e(implode(", ", array_column($pilihanWarna, "nama"))) ?></span>
              </td>
              <td class="text-end text-nowrap"><?= rupiah((int) $s["harga"]) ?></td>
              <td><span class="status <?= $s["status"] === "Tersedia" ? "status-tersedia" : "status-preorder" ?>"><?= e($s["status"]) ?></span></td>
              <td class="text-end text-nowrap pe-3">
                <a class="btn btn-sm btn-outline-dark" href="form.php?id=<?= (int) $s["id"] ?>">Ubah</a>
                <a class="btn btn-sm btn-outline-dark" href="warna.php?id=<?= (int) $s["id"] ?>">Warna</a>
                <form class="d-inline" action="hapus.php" method="post"
                      data-konfirmasi="Hapus <?= e($s["nama"]) ?>? Semua warna dan fotonya ikut terhapus dan tidak bisa dikembalikan.">
                  <input type="hidden" name="id" value="<?= (int) $s["id"] ?>">
                  <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . "/../includes/footer.php"; ?>
