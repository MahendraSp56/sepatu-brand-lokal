<?php
// Katalog: semua sepatu dalam bentuk kartu. Filter kategori dikirim lewat alamat, misalnya katalog.php?kategori=Sneakers
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

$kategori = $_GET["kategori"] ?? "";
if (!is_string($kategori) || !in_array($kategori, KATEGORI, true)) {
    $kategori = ""; // kategori yang tidak dikenal dianggap "Semua"
}

if ($kategori === "") {
    $daftar = $db->query("SELECT * FROM sepatu ORDER BY dibuat_pada DESC, id DESC")->fetchAll();
} else {
    $stmt = $db->prepare("SELECT * FROM sepatu WHERE kategori = ? ORDER BY dibuat_pada DESC, id DESC");
    $stmt->execute([$kategori]);
    $daftar = $stmt->fetchAll();
}

$judul = $kategori === "" ? "Katalog" : "Katalog " . $kategori;
$aktif = "katalog";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <h1 class="halaman-judul">Katalog sepatu</h1>
  <p class="text-secondary">
    <?= count($daftar) ?> model<?= $kategori !== "" ? " di kategori " . e($kategori) : "" ?>.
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
      <p class="mb-2">Belum ada sepatu di kategori ini.</p>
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
