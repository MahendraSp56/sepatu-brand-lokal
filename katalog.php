<?php
// Katalog: semua sepatu dalam bentuk kartu. Filter kategori dikirim lewat alamat, misalnya katalog.php?kategori=Sneakers
// Urutan dan pilihan menyembunyikan Pre-order diambil dari halaman Pengaturan.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

$kategori = $_GET["kategori"] ?? "";
if (!is_string($kategori) || !in_array($kategori, KATEGORI, true)) {
    $kategori = ""; // kategori yang tidak dikenal dianggap "Semua"
}

$atur = pengaturan();
[$teksUrutan, $sqlUrutan] = URUTAN_KATALOG[$atur["urutan"]];

$syarat = [];
$nilai = [];
if ($kategori !== "") {
    $syarat[] = "kategori = ?";
    $nilai[] = $kategori;
}
if ($atur["sembunyikan_po"]) {
    $syarat[] = "status <> 'Pre-order'";
}
$where = $syarat ? " WHERE " . implode(" AND ", $syarat) : "";
$stmt = $db->prepare("SELECT * FROM sepatu" . $where . " ORDER BY " . $sqlUrutan);
$stmt->execute($nilai);
$daftar = $stmt->fetchAll();
$warnaSepatu = warnaLainUntuk($db, array_column($daftar, "id"));

$judul = $kategori === "" ? "Katalog" : "Katalog " . $kategori;
$aktif = "katalog";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <h1 class="halaman-judul">Katalog sepatu</h1>
  <p class="text-secondary">
    <?= count($daftar) ?> model<?= $kategori !== "" ? " di kategori " . e($kategori) : "" ?>.
    Urutan: <?= e($teksUrutan) ?><?= $atur["sembunyikan_po"] ? ", Pre-order disembunyikan" : "" ?>.
    <a href="pengaturan.php#katalog">Ubah di Pengaturan</a>
  </p>

  <nav class="filter mb-4" aria-label="Filter kategori">
    <a class="filter-pil<?= $kategori === "" ? " aktif" : "" ?>" href="katalog.php"
       <?= $kategori === "" ? 'aria-current="page"' : "" ?>>Semua</a>
    <?php foreach (KATEGORI as $k): ?>
      <a class="filter-pil<?= $kategori === $k ? " aktif" : "" ?>" href="katalog.php?kategori=<?= urlencode($k) ?>"
         <?= $kategori === $k ? 'aria-current="page"' : "" ?>><?= e($k) ?></a>
    <?php endforeach; ?>
  </nav>

  <?php if (!$daftar): ?>
    <div class="kosong">
      <p class="mb-2">Belum ada sepatu di kategori ini<?= $atur["sembunyikan_po"] ? " (sepatu Pre-order sedang disembunyikan)" : "" ?>.</p>
      <a href="katalog.php">Lihat semua sepatu</a>
    </div>
  <?php else: ?>
    <div class="row g-3 g-lg-4">
      <?php foreach ($daftar as $s): ?>
        <div class="col-12 col-sm-6 col-lg-4"><?php include __DIR__ . "/includes/kartu.php"; ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
