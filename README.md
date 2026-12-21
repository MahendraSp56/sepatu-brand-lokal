# Galeri Sepatu Lokal

Proyek akhir Pemrograman Web Dasar (A12.76305), dikerjakan mulai minggu 13. Web ini galeri jual beli sepatu buatan perajin lokal. Pembeli memasukkan beberapa sepatu ke keranjang lalu mengirim satu pesanan; PHP memeriksa ulang setiap sepatu dan menghitung totalnya dari harga di database. Pengelola masuk dengan username dan password untuk menambah, mengubah, dan menghapus sepatu serta memproses pesanan.

## Identitas

| | |
|---|---|
| Anggota | Mahendra Saputra (A12.2025.07417)<br>Safira Isti Radisya Putri Kusmainda (A12.2025.07324) |
| Kelas | A12.6302 |
| Program studi | S1 Sistem Informasi, Universitas Dian Nuswantoro |
| Pengampu | Lalang Erawan, M.Kom |
| Topik | Galeri Jual Beli Sepatu Lokal |

## Masalah dan pengguna

- **Pengguna:** pengelola galeri (toko sepatu kecil) dan pembeli.
- **Masalah:** katalog dan pesanan biasanya tersebar di chat. Pembeli perlu melihat model, ukuran, dan harga, lalu memesan di satu tempat, sedangkan pengelola perlu mengubah koleksi tanpa mengedit kode.

## Fitur

- **Beranda:** sepatu terbaru tampil sebagai label kotak sepatu dengan deret ukuran 35–46, lalu kategori, sepatu baru masuk, dan cara memesan.
- **Katalog:** kartu sepatu (foto, nama, pembuat, harga, status, ukuran) dengan filter kategori.
- **Detail sepatu:** penggaris ukuran yang hanya membuka ukuran tersedia, jumlah 1–5 pasang, pratinjau subtotal, dan tombol **Masukkan keranjang**.
- **Keranjang:** daftar sepatu pilihan, ubah jumlah, hapus, total, lalu form nama dan nomor WhatsApp. Angka di menu Keranjang menunjukkan jumlah pasang.
- **Nota pesanan:** satu nota berisi semua sepatu di keranjang beserta subtotal dan total, tersimpan di tabel `pesanan` dan `pesanan_item`.
- **Pengelola (wajib masuk):** tambah, ubah, dan hapus sepatu dengan unggah foto, daftar pesanan masuk (isi pesanan, ubah status, hapus), dan tombol Keluar.

## Teknologi

HTML5, CSS (Bootstrap 5.3.9 dan `style.css`), JavaScript, PHP 8 dengan PDO dan sesi PHP, serta MySQL atau MariaDB dari XAMPP. Bootstrap dan huruf Barlow Condensed (lisensi OFL) ada di folder `assets`, jadi tampilan tetap utuh tanpa internet.

## Cara menjalankan (XAMPP)

1. Salin folder `galeri-sepatu` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, lalu klik **Start** pada Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih `database.sql`, lalu klik **Import**. Database `galeri_sepatu` dibuat bersama 6 sepatu contoh dan satu akun pengelola.
4. Buka **`http://localhost/galeri-sepatu/`**.
5. Untuk halaman Pengelola, masuk dengan username **admin** dan password **galeri123**.
6. Jika user atau password MySQL berbeda dari bawaan XAMPP (`root` tanpa password), ubah `includes/koneksi.php`.

Mengimpor ulang `database.sql` mengembalikan data contoh dan akun admin, lalu menghapus semua pesanan, jadi cocok untuk merapikan data sebelum demo. Jangan membuka berkas lewat `file:///` karena PHP tidak akan berjalan.

Untuk mengganti password admin, buat hash baru di Shell XAMPP dengan `php -r "echo password_hash('passwordbaru', PASSWORD_DEFAULT);"`, lalu tempel hasilnya ke kolom `password_hash` di tabel `pengguna` lewat phpMyAdmin.

## Alur data: form, sesi, PHP, MySQL, nota

Ditelusuri dengan kasus normal:

1. **Detail sepatu:** di `detail.php?id=1` pembeli memilih ukuran 41 dan jumlah 2. JavaScript menampilkan pratinjau subtotal Rp370.000.
2. **Masuk keranjang:** `POST /keranjang-aksi.php` dengan payload `aksi=tambah&id_sepatu=1&ukuran=41&jumlah=2`. PHP memeriksa ukuran terhadap rentang di database (39–43) dan jumlah 1–5, menyimpan baris `1-41` di `$_SESSION["keranjang"]`, lalu membalas 303 ke `keranjang.php`.
3. **Keranjang:** `keranjang.php` membaca sesi, mengambil harga terbaru dari tabel `sepatu`, dan menampilkan subtotal serta total.
4. **Kirim pesanan:** `POST /pesan.php` dengan payload `nama=Rani&whatsapp=081234567890`. Harga dan isi pesanan tidak ikut dikirim browser; PHP mengambilnya dari sesi dan database, lalu memeriksa ulang setiap baris.
5. **Simpan:** dalam satu transaksi, PHP menyimpan satu baris ke `pesanan` (total 370.000) dan satu baris per sepatu ke `pesanan_item`, lalu mengosongkan keranjang.
6. **Respons:** status 200 dan nota PSN-0001 dengan total Rp370.000.

Status lain: **422** jika ada aturan yang dilanggar (disertai daftar perbaikan), **400** jika isian bukan teks, **405** jika `pesan.php` atau `keranjang-aksi.php` dibuka langsung lewat alamat (GET), disertai header `Allow: POST`, dan **401** jika password pengelola salah.

## Struktur folder

```
galeri-sepatu/
├── index.php               Beranda
├── katalog.php             Galeri kartu sepatu dan filter kategori (?kategori=)
├── detail.php              Detail sepatu dan form pilih ukuran (POST ke keranjang-aksi.php)
├── keranjang-aksi.php      Tambah, ubah jumlah, dan hapus isi keranjang (POST)
├── keranjang.php           Isi keranjang dan form data pemesan (POST ke pesan.php)
├── pesan.php               Pemeriksaan ulang, hitung total, simpan, nota
├── database.sql            Tabel pengguna, sepatu, pesanan, pesanan_item, dan data contoh
├── admin/
│   ├── masuk.php           Form masuk pengelola
│   ├── keluar.php          Keluar dari halaman pengelola (POST)
│   ├── index.php           Daftar sepatu dengan tombol Ubah dan Hapus
│   ├── form.php            Form tambah/ubah sepatu sekaligus pemrosesannya
│   ├── hapus.php           Hapus sepatu beserta fotonya (POST)
│   ├── pesanan.php         Daftar pesanan masuk beserta isinya
│   └── pesanan-aksi.php    Ubah status atau hapus pesanan (POST)
├── includes/
│   ├── koneksi.php         Koneksi PDO ke MySQL
│   ├── fungsi.php          Aturan bersama: e(), rupiah(), angka(), batas ukuran, jumlah, dan harga
│   ├── sesi.php            Sesi PHP, wajibMasuk(), jumlahKeranjang()
│   ├── keranjang.php       isiKeranjang(): isi keranjang dengan harga dari database
│   ├── header.php          <head> dan navigasi
│   ├── footer.php          Kaki halaman dan skrip
│   ├── kartu.php           Satu kartu sepatu
│   └── nav-pengelola.php   Menu halaman pengelola dan tombol Keluar
├── assets/
│   ├── css/                bootstrap.min.css, style.css
│   ├── js/                 bootstrap.bundle.min.js, script.js
│   ├── fonts/              Barlow Condensed dan lisensinya
│   └── img/ikon.svg        Ikon tab browser
├── uploads/                Foto sepatu (6 foto contoh dan foto yang diunggah)
└── dokumentasi/
    └── tangkapan-layar/    Tangkapan layar hasil uji
```

## Nama field HTML dan kunci PHP

**Form pilih ukuran** (`detail.php` → `keranjang-aksi.php`, metode POST)

| name | Kunci PHP | Aturan di server | Bantuan browser |
|---|---|---|---|
| `aksi` (hidden) | `$_POST['aksi']` | `tambah`, `ubah`, atau `hapus` | – |
| `id_sepatu` (hidden) | `$_POST['id_sepatu']` | Angka, sepatunya harus ada | – |
| `ukuran` (radio) | `$_POST['ukuran']` | Di rentang ukuran sepatu itu | Ukuran di luar rentang dikunci (`disabled`), `required` |
| `jumlah` | `$_POST['jumlah']` | Bilangan bulat 1–5, gabungan di keranjang tetap maksimal 5 per ukuran | `type="number" min="1" max="5"` |

**Form keranjang** (`keranjang.php` → `keranjang-aksi.php`): `aksi=ubah` dengan `kunci` (misalnya `1-41`) dan `jumlah`, atau `aksi=hapus` dengan `kunci`.

**Form data pemesan** (`keranjang.php` → `pesan.php`, metode POST)

| name | Kunci PHP | Aturan di server | Bantuan browser |
|---|---|---|---|
| `nama` | `$_POST['nama']` | Wajib, maksimal 60 karakter setelah `trim` | `required maxlength="60"` |
| `whatsapp` | `$_POST['whatsapp']` | 10–13 angka | `type="tel" pattern="[0-9]{10,13}"` |

**Form masuk** (`admin/masuk.php`, metode POST): `username` dan `password`, dicocokkan dengan `password_verify()`.

**Form sepatu** (`admin/form.php`, metode POST, `enctype="multipart/form-data"`)

| name | Kunci PHP | Aturan di server |
|---|---|---|
| `nama`, `pembuat` | `$_POST['nama']`, `$_POST['pembuat']` | Wajib, maksimal 60 karakter |
| `kategori` | `$_POST['kategori']` | Sneakers, Formal, Sandal, atau Olahraga |
| `ukuran_min`, `ukuran_maks` | `$_POST['ukuran_min']`, `$_POST['ukuran_maks']` | 35–46, ukuran terkecil tidak lebih besar dari terbesar |
| `harga` | `$_POST['harga']` | Rp10.000–Rp5.000.000 |
| `status` | `$_POST['status']` | Tersedia atau Pre-order |
| `foto` | `$_FILES['foto']` | JPG atau PNG (dicek dari isi berkas), maksimal 2 MB, wajib saat tambah |
| `id` (hidden, saat ubah) | `$_POST['id']` | Sepatunya harus ada |

## Peran JavaScript

`assets/js/script.js` berisi tiga hal: pratinjau subtotal (harga × jumlah) di halaman detail, pratinjau foto sebelum diunggah, dan konfirmasi sebelum menghapus. Semua aturan diulang di PHP. Uji JS-03 menunjukkan keranjang dan pesanan tetap diproses saat JavaScript dimatikan.

## Keamanan sederhana

- Password pengelola disimpan sebagai hash `password_hash()`, dan ID sesi diganti setelah berhasil masuk.
- Semua kueri memakai prepared statement PDO, dan semua teks dari pengguna dicetak lewat `htmlspecialchars()`.
- Cookie sesi memakai `HttpOnly` dan `SameSite=Lax`.
- Harga tidak pernah diambil dari browser. Keranjang di sesi hanya menyimpan id sepatu, ukuran, dan jumlah.

## Hasil uji

Lingkungan uji: PHP 8.3.6 built-in server, MariaDB 10.11, dan Google Chrome headless (Linux), 21 Desember 2026. Semua 30 uji antarmuka dan 7 uji permintaan langsung lolos. Kami belum menjalankannya di XAMPP laptop, jadi ulangi empat kasus lembar bimbingan di XAMPP sebelum demo dan catat hasilnya di lembar.

**Kasus di lembar bimbingan**

| ID | Masukan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| T-01 Normal | Sneakers Kanvas, ukuran 41, jumlah 2 | Nota, total Rp370.000 | Masuk keranjang (303), POST pesan.php 200, nota Rp370.000 | L |
| T-02 Batas | Ukuran 43 (batas atas), jumlah 5 | Tersimpan, total Rp925.000 | 200, Rp925.000 | L |
| T-03 Tidak valid | Ukuran 45, kunci dibuka di DevTools | Ditolak, ukuran tidak tersedia | 422, "Ukuran tidak tersedia. Pilih ukuran 39–43." | L |
| T-04 Layar kecil | Lebar 360 px | Galeri 1 kolom, tombol terlihat | Tanpa gulir samping di katalog, detail, dan keranjang (lebar 360 = 360); tombol di x 29–331 | L |

Cara mengulang T-03: tekan F12, buka Elements, cari `id="ukuran-45"`, hapus atribut `disabled`, klik ukuran 45, lalu **Masukkan keranjang**. Di tab Network, `keranjang-aksi.php` berstatus 422.

**Keranjang**

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| KR-01 | Sneakers Kanvas 41 × 2 dan Pantofel Kulit Hitam 42 × 1 | Satu nota dua baris, Rp720.000 | Keranjang 2 baris, menu menunjukkan 3; nota 200, 2 baris, Rp720.000 | L |
| KR-02 | Sneakers Kanvas 41: sudah 4, tambah 2 | Ditolak | 422, "Maksimal 5 pasang per ukuran..." | L |
| KR-03 | Ubah jumlah menjadi 1, lalu hapus | Total berubah, lalu kosong | Rp185.000, lalu "Keranjang masih kosong." | L |
| KR-04 | Kirim ulang pesan.php setelah nota (seperti F5) | Tidak ada pesanan ganda | 422, keranjang kosong | L |
| KR-05 | WhatsApp 0812 dikirim tanpa browser | 422, isian tetap ada | 422, nama dan nomor tetap terisi di keranjang | L |

**Login pengelola**

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| L-01 | Buka Pengelola tanpa login | Diarahkan ke form masuk | 303 ke `/admin/masuk.php` | L |
| L-02 | Password salah | Ditolak | 401, "Username atau password salah." | L |
| L-03 | admin / galeri123 | Masuk ke Data sepatu | `/admin/index.php`, judul Data sepatu | L |
| L-04 | Klik Keluar, lalu buka Pesanan masuk | Diarahkan lagi ke form masuk | "Anda sudah keluar dari halaman pengelola.", lalu `/admin/masuk.php` | L |

**Uji lain**

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| B-01 | Jumlah 0 | Browser menahan kiriman | Ditahan, pesan bawaan browser muncul | L |
| S-01 | `pesan.php` dibuka lewat alamat (GET) | 405 | 405, `Allow: POST` | L |
| S-02 | `nama[]` dikirim sebagai array | 400 | 400, "Semua isian harus berupa teks." | L |
| S-03 | `keranjang-aksi.php` dibuka lewat alamat (GET) | 405 | 405 | L |
| S-04 | POST `admin/hapus.php` tanpa login | Ditolak | 303 ke form masuk | L |
| S-05 | Nama `<b>Rani</b>` | Tampil sebagai teks | Tercetak `&lt;b&gt;Rani&lt;/b&gt;` | L |
| S-06 | Jumlah 2.5 | 422 | 422 | L |
| S-07 | `aksi=bayar` | 400 | 400 | L |
| JS-01 | Jumlah 2 pada Sneakers Kanvas | Pratinjau Rp370.000 | Rp370.000 | L |
| JS-02 | Memilih foto di form tambah | Pratinjau foto muncul | Muncul | L |
| JS-03 | JavaScript dimatikan, Sepatu Lari Ringan 40 × 3 | Nota tetap muncul, Rp825.000 | Rp825.000 | L |
| F-01 | Filter kategori Formal | Hanya sepatu Formal | Pantofel Kulit Hitam, Loafer Suede Cokelat | L |
| C-01 | Tambah sepatu dengan foto JPG | Tersimpan | "Sepatu baru ditambahkan." | L |
| C-02 | Ubah harga menjadi 165000 | Rp165.000 | Rp165.000 | L |
| C-03 | Unggah berkas PDF | Ditolak | 422, "Foto harus berformat JPG atau PNG." | L |
| C-04 | PDF yang diganti nama menjadi `.jpg` | Ditolak | 422, pesan yang sama | L |
| C-05 | Foto JPG 6,1 MB | Ditolak | 422, "Ukuran foto maksimal 2 MB." | L |
| C-06 | Ukuran terkecil 44, terbesar 39 | Ditolak | 422, "Ukuran terkecil tidak boleh lebih besar dari ukuran terbesar." | L |
| C-07 | Isian setelah ditolak | Nilai yang diketik tetap ada | Tetap ada | L |
| C-08 | Hapus sepatu, konfirmasi OK | Hilang dari daftar | Hilang, "Sepatu dihapus." | L |
| C-09 | Hapus sepatu, klik Batal | Tidak ada yang terhapus | 6 sepatu tetap ada | L |
| C-10 | Ubah status pesanan berisi 2 sepatu | Diproses | Diproses, isi pesanan 2 baris | L |
| K-01 | Konsol browser | Tanpa galat | Tidak ada, selain status 401 dan 422 yang memang disengaja | L |

## Tangkapan layar

| Berkas | Isi |
|---|---|
| `dokumentasi/tangkapan-layar/01-beranda.png` | Beranda |
| `02-katalog.png` | Katalog semua sepatu |
| `03-detail.png` | Detail Sneakers Kanvas, ukuran 41, pratinjau Rp370.000 |
| `04-nota.png` | Nota PSN-0001 |
| `05-tolak-ukuran-45.png` | Penolakan ukuran 45 (422) |
| `06-katalog-360px.png`, `07-detail-360px.png`, `14-keranjang-360px.png` | Tampilan layar 360 px |
| `08-pengelola-sepatu.png` | Daftar sepatu di halaman pengelola |
| `09-form-tambah.png` | Form tambah dengan pratinjau foto |
| `10-pesanan-masuk.png` | Daftar pesanan masuk beserta isinya |
| `11-keranjang.png` | Keranjang berisi dua sepatu |
| `12-nota-banyak.png` | Nota dengan dua sepatu, Rp720.000 |
| `13-masuk-pengelola.png` | Form masuk pengelola |

## Keterbatasan

- Hanya satu akun pengelola, tanpa batas percobaan login.
- Form belum memakai token CSRF; perlindungannya baru dari cookie `SameSite=Lax`.
- Keranjang tersimpan di sesi, jadi hilang saat sesi browser berakhir.
- Tanpa ongkir dan pembayaran online. Penjual mengurus pembayaran lewat WhatsApp.
- Data dan harga sepatu adalah contoh.
- Hanya untuk lingkungan lokal (localhost).
