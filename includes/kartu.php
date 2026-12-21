<?php
// Satu kartu sepatu untuk beranda dan katalog.
// Membutuhkan $s (satu baris tabel sepatu) dan $base.
$min = (int) $s["ukuran_min"];
$maks = (int) $s["ukuran_maks"];
?>
<article class="kartu-sepatu">
  <img class="kartu-foto" src="<?= $base ?>uploads/<?= e($s["foto"]) ?>" alt="" width="800" height="600" loading="lazy">
  <div class="kartu-isi">
    <p class="kartu-pembuat"><?= e($s["pembuat"]) ?></p>
    <h3 class="kartu-nama">
      <a class="stretched-link" href="<?= $base ?>detail.php?id=<?= (int) $s["id"] ?>"><?= e($s["nama"]) ?></a>
    </h3>
    <p class="kartu-harga"><?= rupiah((int) $s["harga"]) ?></p>
    <div class="kartu-bawah">
      <span class="status <?= $s["status"] === "Tersedia" ? "status-tersedia" : "status-preorder" ?>"><?= e($s["status"]) ?></span>
      <span class="kartu-ukuran">Ukuran <?= e(teksUkuran($s)) ?></span>
    </div>
    <div class="penggaris-mini" aria-hidden="true">
      <?php for ($u = UKURAN_TERKECIL; $u <= UKURAN_TERBESAR; $u++): ?>
        <span<?= $u >= $min && $u <= $maks ? ' class="ada"' : "" ?>></span>
      <?php endfor; ?>
    </div>
  </div>
</article>
