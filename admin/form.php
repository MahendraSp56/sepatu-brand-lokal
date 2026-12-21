<?php
// Form tambah dan ubah sepatu. Halaman ini sekaligus memproses kirimannya (POST).
// Tanpa ?id= berarti tambah; dengan ?id= berarti ubah.
require __DIR__ . "/../includes/koneksi.php";
require __DIR__ . "/../includes/fungsi.php";
require __DIR__ . "/../includes/sesi.php";
wajibMasuk();

$errors = [];
$sepatuLama = null;

// Saat form dibuka (GET) id diambil dari alamat, saat dikirim (POST) dari input hidden.
$idTeks = $_SERVER["REQUEST_METHOD"] === "POST" ? ($_POST["id"] ?? "") : ($_GET["id"] ?? "");
if ($idTeks !== "") {
    $id = angka($idTeks);
    if (is_int($id)) {
        $stmt = $db->prepare("SELECT * FROM sepatu WHERE id = ?");
        $stmt->execute([$id]);
        $sepatuLama = $stmt->fetch() ?: null;
    }
    if ($sepatuLama === null) {
        http_response_code(404);
        exit("Sepatu tidak ditemukan.");
    }
}
$modeUbah = $sepatuLama !== null;

// Isian awal form: data lama saat mengubah, atau kosong saat menambah.
$data = $sepatuLama ?? [
    "nama" => "", "pembuat" => "", "kategori" => "", "ukuran_min" => "",
    "ukuran_maks" => "", "harga" => "", "status" => "Tersedia", "foto" => "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = $_POST["nama"] ?? "";
    $pembuat = $_POST["pembuat"] ?? "";
    $kategori = $_POST["kategori"] ?? "";
    $ukuranMin = $_POST["ukuran_min"] ?? "";
    $ukuranMaks = $_POST["ukuran_maks"] ?? "";
    $harga = $_POST["harga"] ?? "";
    $status = $_POST["status"] ?? "";

    foreach ([$nama, $pembuat, $kategori, $ukuranMin, $ukuranMaks, $harga, $status] as $isian) {
        if (!is_string($isian)) {
            http_response_code(400);
            exit("Semua isian harus berupa teks.");
        }
    }

    $nama = trim($nama);
    $pembuat = trim($pembuat);
    // Isian disimpan supaya form tampil lagi dengan nilai yang sama jika ada kesalahan.
    $data = array_merge($data, [
        "nama" => $nama, "pembuat" => $pembuat, "kategori" => $kategori, "ukuran_min" => $ukuranMin,
        "ukuran_maks" => $ukuranMaks, "harga" => $harga, "status" => $status,
    ]);

    if ($nama === "" || mb_strlen($nama, "UTF-8") > 60) {
        $errors[] = "Nama sepatu wajib diisi, maksimal 60 karakter.";
    }
    if ($pembuat === "" || mb_strlen($pembuat, "UTF-8") > 60) {
        $errors[] = "Nama pembuat wajib diisi, maksimal 60 karakter.";
    }
    if (!in_array($kategori, KATEGORI, true)) {
        $errors[] = "Pilih kategori dari daftar.";
    }
    $min = angka($ukuranMin);
    $maks = angka($ukuranMaks);
    if (!is_int($min) || !is_int($maks) ||
        $min < UKURAN_TERKECIL || $min > UKURAN_TERBESAR || $maks < UKURAN_TERKECIL || $maks > UKURAN_TERBESAR) {
        $errors[] = "Ukuran harus angka 35 sampai 46.";
    } elseif ($min > $maks) {
        $errors[] = "Ukuran terkecil tidak boleh lebih besar dari ukuran terbesar.";
    }
    $hargaAngka = angka($harga);
    if (!is_int($hargaAngka) || $hargaAngka < HARGA_TERENDAH || $hargaAngka > HARGA_TERTINGGI) {
        $errors[] = "Harga harus Rp10.000 sampai Rp5.000.000, ditulis tanpa titik.";
    }
    if (!in_array($status, STATUS_SEPATU, true)) {
        $errors[] = "Pilih status Tersedia atau Pre-order.";
    }

    // Pemeriksaan foto. Saat mengubah, foto boleh dikosongkan agar foto lama tetap dipakai.
    $foto = $_FILES["foto"] ?? null;
    $adaFotoBaru = is_array($foto) && is_int($foto["error"] ?? null) && $foto["error"] !== UPLOAD_ERR_NO_FILE;
    $ekstensi = "";
    if (!$adaFotoBaru) {
        if (!$modeUbah) {
            $errors[] = "Foto sepatu wajib diunggah.";
        }
    } elseif ($foto["error"] === UPLOAD_ERR_INI_SIZE || $foto["error"] === UPLOAD_ERR_FORM_SIZE ||
              $foto["size"] > FOTO_MAKS_BYTE) {
        $errors[] = "Ukuran foto maksimal 2 MB.";
    } elseif ($foto["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "Foto gagal diunggah. Pilih ulang fotonya.";
    } else {
        // Jenis berkas dicek dari isinya, bukan dari nama berkas.
        // getimagesize() mengembalikan false jika berkas bukan gambar.
        $infoGambar = @getimagesize($foto["tmp_name"]);
        $jenis = $infoGambar["mime"] ?? "";
        $daftarJenis = ["image/jpeg" => "jpg", "image/png" => "png"];
        if (isset($daftarJenis[$jenis])) {
            $ekstensi = $daftarJenis[$jenis];
        } else {
            $errors[] = "Foto harus berformat JPG atau PNG.";
        }
    }

    if (!$errors) {
        $namaFoto = $data["foto"]; // foto lama saat mengubah
        if ($adaFotoBaru) {
            $namaFoto = "sepatu-" . bin2hex(random_bytes(6)) . "." . $ekstensi;
            if (!move_uploaded_file($foto["tmp_name"], __DIR__ . "/../uploads/" . $namaFoto)) {
                $errors[] = "Foto tidak bisa disimpan. Pastikan folder uploads ada.";
            }
        }
    }

    if (!$errors) {
        $nilai = [$nama, $pembuat, $kategori, $min, $maks, $hargaAngka, $status, $namaFoto];
        if ($modeUbah) {
            $stmt = $db->prepare(
                "UPDATE sepatu SET nama = ?, pembuat = ?, kategori = ?, ukuran_min = ?, ukuran_maks = ?,
                 harga = ?, status = ?, foto = ? WHERE id = ?"
            );
            $stmt->execute(array_merge($nilai, [$sepatuLama["id"]]));
            if ($adaFotoBaru) {
                hapusFoto($sepatuLama["foto"]);
            }
            $kode = "diubah";
        } else {
            $stmt = $db->prepare(
                "INSERT INTO sepatu (nama, pembuat, kategori, ukuran_min, ukuran_maks, harga, status, foto)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute($nilai);
            $kode = "ditambah";
        }
        header("Location: index.php?pesan=" . $kode, true, 303);
        exit;
    }
    http_response_code(422);
}

$judul = $modeUbah ? "Ubah sepatu" : "Tambah sepatu";
$aktif = "pengelola";
$base = "../";
$subAktif = "sepatu";
require __DIR__ . "/../includes/header.php";
?>
<div class="container">
  <?php require __DIR__ . "/../includes/nav-pengelola.php"; ?>
  <h1 class="halaman-judul"><?= $modeUbah ? "Ubah sepatu" : "Tambah sepatu" ?></h1>

  <?php if ($errors): ?>
    <div class="alert alert-danger" role="alert">
      <p class="fw-semibold mb-1">Periksa kembali isian:</p>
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

  <form class="form-sepatu" action="form.php" method="post" enctype="multipart/form-data">
    <?php if ($modeUbah): ?>
      <input type="hidden" name="id" value="<?= (int) $sepatuLama["id"] ?>">
    <?php endif; ?>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="nama">Nama sepatu</label>
        <input class="form-control" id="nama" name="nama" type="text" maxlength="60" required value="<?= e($data["nama"]) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="pembuat">Pembuat</label>
        <input class="form-control" id="pembuat" name="pembuat" type="text" maxlength="60" required
               placeholder="Contoh: Perajin Cibaduyut, Bandung" value="<?= e($data["pembuat"]) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label" for="kategori">Kategori</label>
        <select class="form-select" id="kategori" name="kategori" required>
          <option value="">Pilih kategori</option>
          <?php foreach (KATEGORI as $k): ?>
            <option value="<?= e($k) ?>"<?= $data["kategori"] === $k ? " selected" : "" ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status" required>
          <?php foreach (STATUS_SEPATU as $st): ?>
            <option value="<?= e($st) ?>"<?= $data["status"] === $st ? " selected" : "" ?>><?= e($st) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="harga">Harga (rupiah)</label>
        <input class="form-control" id="harga" name="harga" type="number" min="10000" max="5000000" step="1"
               required aria-describedby="bantuan-harga" value="<?= e($data["harga"]) ?>">
        <div id="bantuan-harga" class="form-text">Angka saja, misalnya 185000.</div>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label" for="ukuran_min">Ukuran terkecil</label>
        <input class="form-control" id="ukuran_min" name="ukuran_min" type="number" min="35" max="46" required value="<?= e($data["ukuran_min"]) ?>">
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label" for="ukuran_maks">Ukuran terbesar</label>
        <input class="form-control" id="ukuran_maks" name="ukuran_maks" type="number" min="35" max="46" required value="<?= e($data["ukuran_maks"]) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="foto">Foto sepatu</label>
        <input class="form-control" id="foto" name="foto" type="file" accept="image/jpeg,image/png"
               aria-describedby="bantuan-foto"<?= $modeUbah ? "" : " required" ?>>
        <div id="bantuan-foto" class="form-text">
          JPG atau PNG, maksimal 2 MB.<?= $modeUbah ? " Kosongkan jika foto tidak diganti." : "" ?>
        </div>
        <img id="pratinjau-foto" class="pratinjau-foto" alt="Pratinjau foto sepatu"
             src="<?= $modeUbah ? "../uploads/" . e($data["foto"]) : "" ?>"<?= $modeUbah ? "" : " hidden" ?>>
      </div>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-4">
      <button class="btn btn-kulit" type="submit"><?= $modeUbah ? "Simpan perubahan" : "Tambah sepatu" ?></button>
      <a class="btn btn-outline-secondary" href="index.php">Batal</a>
    </div>
  </form>
</div>
<?php require __DIR__ . "/../includes/footer.php"; ?>
