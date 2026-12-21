<?php
// Menu kecil di halaman pengelola. $subAktif diisi "sepatu" atau "pesanan".
$subAktif = $subAktif ?? "";
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <ul class="nav nav-pills nav-pengelola">
    <li class="nav-item">
      <a class="nav-link<?= $subAktif === "sepatu" ? " active" : "" ?>" href="index.php"
         <?= $subAktif === "sepatu" ? 'aria-current="page"' : "" ?>>Data sepatu</a>
    </li>
    <li class="nav-item">
      <a class="nav-link<?= $subAktif === "pesanan" ? " active" : "" ?>" href="pesanan.php"
         <?= $subAktif === "pesanan" ? 'aria-current="page"' : "" ?>>Pesanan masuk</a>
    </li>
  </ul>
  <form class="d-flex align-items-center gap-2" action="keluar.php" method="post">
    <span class="small text-secondary">Masuk sebagai <strong><?= e($_SESSION["pengelola"]["username"] ?? "") ?></strong></span>
    <button class="btn btn-sm btn-outline-dark" type="submit">Keluar</button>
  </form>
</div>
