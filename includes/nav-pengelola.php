<?php
// Menu kecil di halaman pengelola. $subAktif diisi "sepatu" atau "pesanan".
$subAktif = $subAktif ?? "";
?>
<ul class="nav nav-pills nav-pengelola mb-4">
  <li class="nav-item">
    <a class="nav-link<?= $subAktif === "sepatu" ? " active" : "" ?>" href="index.php"
       <?= $subAktif === "sepatu" ? 'aria-current="page"' : "" ?>>Data sepatu</a>
  </li>
  <li class="nav-item">
    <a class="nav-link<?= $subAktif === "pesanan" ? " active" : "" ?>" href="pesanan.php"
       <?= $subAktif === "pesanan" ? 'aria-current="page"' : "" ?>>Pesanan masuk</a>
  </li>
</ul>
