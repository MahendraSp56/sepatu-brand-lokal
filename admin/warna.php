<?php
// Warna satu sepatu. Pengelola bisa menambah warna lain beserta fotonya atau menghapusnya.
// Warna utama dan fotonya diubah lewat form Ubah sepatu. Halaman ini sekaligus memproses kirimannya (POST).
require __DIR__ . "/../includes/koneksi.php";
require __DIR__ . "/../includes/fungsi.php";
require __DIR__ . "/../includes/sesi.php";
wajibMasuk();

$idTeks = $_SERVER["REQUEST_METHOD"] === "POST" ? ($_POST["id"] ?? "") : ($_GET["id"] ?? "");
$id = is_string($idTeks) ? angka($idTeks) : false;
$sepatu = false;
if (is_int($id)) {
    $stmt = $db->prepare("SELECT * FROM sepatu WHERE id = ?");
    $stmt->execute([$id]);
    $sepatu = $stmt->fetch();
}
if (!$sepatu) {
    http_response_code(404);
    exit("Sepatu tidak ditemukan.");
}

$stmt = $db->prepare("SELECT * FROM warna_sepatu WHERE id_sepatu = ? ORDER BY id");
$stmt->execute([$sepatu["id"]]);
$warnaLain = $stmt->fetchAll();

$errors = [];
$isian = ["nama" => "", "kode_hex" => "#262626"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";
    if (!is_string($aksi)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }

    if ($aksi === "hapus") {
        $idWarna = angka($_POST["id_warna"] ?? "");
        $warna = null;
        foreach ($warnaLain as $w) {
            if ((int) $w["id"] === $idWarna) {
                $warna = $w;
            }
        }
        if ($warna === null) {
            http_response_code(404);
            exit("Warna tidak ditemukan pada sepatu ini.");
        }
        // Pesanan lama tetap utuh karena nama warna sudah disalin ke pesanan_item.
        $db->prepare("DELETE FROM warna_sepatu WHERE id = ?")->execute([$warna["id"]]);
        hapusFoto($warna["foto"]);
        header("Location: warna.php?id=" . (int) $sepatu["id"] . "&pesan=dihapus", true, 303);
        exit;
    }

    if ($aksi !== "tambah") {
        http_response_code(400);
        exit("Aksi tidak dikenal.");
    }

    $nama = $_POST["nama"] ?? "";
    $kodeTeks = $_POST["kode_hex"] ?? "";
    if (!is_string($nama) || !is_string($kodeTeks)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }
    $nama = trim($nama);
    $isian = ["nama" => $nama, "kode_hex" => $kodeTeks];

    if (count($warnaLain) >= WARNA_LAIN_MAKS) {
        $errors[] = "Satu sepatu paling banyak punya " . WARNA_LAIN_MAKS . " warna lain. Hapus salah satu warna dulu.";
    }
    if ($nama === "" || mb_strlen($nama, "UTF-8") > 30) {
        $errors[] = "Nama warna wajib diisi, maksimal 30 karakter.";
    } else {
        $namaKecil = mb_strtolower($nama, "UTF-8");
        $sudahAda = mb_strtolower($sepatu["warna"], "UTF-8") === $namaKecil;
        foreach ($warnaLain as $w) {
            $sudahAda = $sudahAda || mb_strtolower($w["nama"], "UTF-8") === $namaKecil;
        }
        if ($sudahAda) {
            $errors[] = "Warna " . $nama . " sudah ada untuk sepatu ini.";
        }
    }
    $kodeHex = kodeWarna($kodeTeks);
    if ($kodeHex === false) {
        $errors[] = "Kode warna harus berbentuk #RRGGBB, misalnya #262626.";
    }
    $foto = $_FILES["foto"] ?? null;
    $ekstensi = periksaFoto($foto, true, "Foto warna wajib diunggah.", $errors);

    if (!$errors) {
        $namaFoto = simpanFoto($foto, $ekstensi);
        if ($namaFoto === "") {
            $errors[] = "Foto tidak bisa disimpan. Pastikan folder uploads ada.";
        } else {
            $stmt = $db->prepare("INSERT INTO warna_sepatu (id_sepatu, nama, kode_hex, foto) VALUES (?, ?, ?, ?)");
            $stmt->execute([$sepatu["id"], $nama, $kodeHex, $namaFoto]);
            header("Location: warna.php?id=" . (int) $sepatu["id"] . "&pesan=ditambah", true, 303);
            exit;
        }
    }
    http_response_code(422);
}

$pilihanWarna = daftarWarna($sepatu, $warnaLain);
$bisaTambah = count($warnaLain) < WARNA_LAIN_MAKS;
$pesanInfo = [
    "ditambah" => "Warna baru ditambahkan.",
    "dihapus" => "Warna dihapus.",
];
$kode = $_GET["pesan"] ?? "";
$info = is_string($kode) ? ($pesanInfo[$kode] ?? "") : "";

$judul = "Warna " . $sepatu["nama"];
$aktif = "pengaturan";
$base = "../";
$subAktif = "sepatu";
require __DIR__ . "/../includes/header.php";
?>
<div class="container">
  <?php require __DIR__ . "/../includes/nav-pengelola.php"; ?>

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
    <h1 class="halaman-judul mb-0">Warna <?= e($sepatu["nama"]) ?></h1>
    <a class="btn btn-outline-dark" href="../detail.php?id=<?= (int) $sepatu["id"] ?>">Lihat di toko</a>
  </div>
  <p class="text-secondary">
    <?= count($pilihanWarna) ?> warna. Warna utama (<?= e($sepatu["warna"]) ?>) dan fotonya diubah lewat
    <a href="form.php?id=<?= (int) $sepatu["id"] ?>">Ubah sepatu</a>. Foto warna utama menjadi sampul di katalog.
  </p>

  <?php if ($info !== ""): ?>
    <div class="alert alert-success" role="status"><?= e($info) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert alert-danger" role="alert">
      <p class="fw-semibold mb-1">Warna belum ditambahkan:</p>
      <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
          <li><?= e($error) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($_FILES["foto"]["name"] ?? false): ?>
        <p class="mb-0 mt-1 small">Pilih ulang fotonya sebelum mengirim lagi.</p>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-7">
      <ul class="daftar-warna-admin">
        <?php foreach ($pilihanWarna as $w): ?>
          <li class="warna-admin">
            <img class="thumb" src="../uploads/<?= e($w["foto"]) ?>" alt="" width="72" height="54">
            <div class="flex-grow-1">
              <p class="mb-0 fw-semibold">
                <span class="warna-bulat warna-kecil" style="--warna: <?= e($w["kode_hex"]) ?>" aria-hidden="true"></span><?= e($w["nama"]) ?>
                <?php if ($w["id"] === 0): ?><span class="status status-utama ms-1">Utama</span><?php endif; ?>
              </p>
              <p class="small text-secondary mb-0"><?= e($w["kode_hex"]) ?></p>
            </div>
            <?php if ($w["id"] === 0): ?>
              <a class="btn btn-sm btn-outline-dark" href="form.php?id=<?= (int) $sepatu["id"] ?>">Ubah</a>
            <?php else: ?>
              <form action="warna.php" method="post"
                    data-konfirmasi="Hapus warna <?= e($w["nama"]) ?>? Fotonya ikut terhapus dan tidak bisa dikembalikan.">
                <input type="hidden" name="id" value="<?= (int) $sepatu["id"] ?>">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id_warna" value="<?= $w["id"] ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
              </form>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="col-lg-5">
      <form class="form-sepatu" action="warna.php" method="post" enctype="multipart/form-data">
        <h2 class="blok-judul">Tambah warna</h2>
        <?php if (!$bisaTambah): ?>
          <p class="mb-0">Sepatu ini sudah punya <?= WARNA_LAIN_MAKS ?> warna lain, batas terbanyak. Hapus salah satu warna untuk menambah yang baru.</p>
        <?php else: ?>
          <input type="hidden" name="id" value="<?= (int) $sepatu["id"] ?>">
          <input type="hidden" name="aksi" value="tambah">
          <div class="row g-3">
            <div class="col-8">
              <label class="form-label" for="nama">Nama warna</label>
              <input class="form-control" id="nama" name="nama" type="text" maxlength="30" required
                     placeholder="Contoh: Biru Navy" value="<?= e($isian["nama"]) ?>">
            </div>
            <div class="col-4">
              <label class="form-label" for="kode_hex">Kode warna</label>
              <input class="form-control form-control-color w-100" id="kode_hex" name="kode_hex" type="color"
                     value="<?= e(kodeWarna($isian["kode_hex"]) ?: "#262626") ?>" title="Pilih warna yang paling mirip">
            </div>
            <div class="col-12">
              <label class="form-label" for="foto">Foto sepatu warna ini</label>
              <input class="form-control" id="foto" name="foto" type="file" accept="image/jpeg,image/png" required
                     aria-describedby="bantuan-foto">
              <div id="bantuan-foto" class="form-text">JPG atau PNG, maksimal 2 MB. Pakai sudut foto yang sama dengan foto warna utama.</div>
              <img id="pratinjau-foto" class="pratinjau-foto" alt="Pratinjau foto warna" src="" hidden>
            </div>
          </div>
          <button class="btn btn-kulit mt-4" type="submit">Tambah warna</button>
        <?php endif; ?>
      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . "/../includes/footer.php"; ?>
