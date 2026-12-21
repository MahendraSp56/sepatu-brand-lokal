# Galeri Sepatu Lokal

Proyek akhir Pemrograman Web Dasar (A12.76305), dikerjakan mulai minggu 13. Web ini galeri jual beli sepatu buatan perajin lokal. Pengelola menambah, mengubah, dan menghapus sepatu; pembeli melihat galeri, memilih ukuran, lalu mengirim pesanan, dan PHP memeriksa ulang pesanan itu serta menghitung totalnya dari harga di database.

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

- **Beranda:** sepatu terbaru tampil sebagai label kotak sepatu, lengkap dengan deret ukuran 35–46. Ada juga kategori, sepatu baru masuk, dan cara memesan.
- **Katalog:** kartu sepatu (foto, nama, pembuat, harga, status, ukuran) dengan filter kategori.
- **Detail sepatu:** penggaris ukuran 35–46 yang hanya membuka ukuran tersedia, form pesanan, dan pratinjau total.
- **Nota pesanan:** rincian dan total harga, tersimpan di tabel `pesanan`.
- **Pengelola:** tambah, ubah, dan hapus sepatu dengan unggah foto, plus daftar pesanan masuk (ubah status, hapus pesanan).

## Teknologi

HTML5, CSS (Bootstrap 5.3.9 dan `style.css`), JavaScript, PHP 8 dengan PDO, dan MySQL atau MariaDB dari XAMPP. Bootstrap dan huruf Barlow Condensed (lisensi OFL) disimpan di folder `assets`, jadi tampilan tetap utuh tanpa internet.

## Cara menjalankan (XAMPP)

1. Salin folder `galeri-sepatu` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, lalu klik **Start** pada Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih `database.sql`, lalu klik **Import**. Database `galeri_sepatu` dibuat bersama 6 sepatu contoh.
4. Buka **`http://localhost/galeri-sepatu/`**.
5. Jika user atau password MySQL berbeda dari bawaan XAMPP (`root` tanpa password), ubah `includes/koneksi.php`.

Mengimpor ulang `database.sql` akan mengembalikan data contoh dan menghapus semua pesanan, jadi bisa dipakai untuk merapikan data sebelum demo. Jangan membuka berkas lewat `file:///` karena PHP tidak akan dijalankan.

## Alur data: form, PHP, MySQL, nota

Ditelusuri dengan kasus normal:

1. **Browser:** di `detail.php?id=1` pembeli memilih ukuran 41, jumlah 2, lalu mengisi nama dan WhatsApp. JavaScript menampilkan pratinjau Rp370.000.
2. **Permintaan:** `POST /pesan.php` dengan payload `id_sepatu=1&ukuran=41&jumlah=2&nama=Rani&whatsapp=081234567890`.
3. **Pemeriksaan di server:** `pesan.php` membaca `$_POST`, lalu memeriksa tipe (`is_string`), merapikan (`trim`), dan mengubah angka (`angka()`). PHP mencocokkan ukuran dengan rentang di database, membatasi jumlah 1–5, dan meminta WhatsApp 10–13 angka. Harga ikut dibaca dari tabel `sepatu`, sehingga pembeli tidak bisa mengubahnya lewat browser.
4. **Hitung dan simpan:** total = 185.000 × 2 = 370.000, lalu disimpan ke tabel `pesanan` dengan `INSERT`.
5. **Respons:** status 200 dan halaman nota PSN-0001 dengan total Rp370.000.

Status lain: **422** jika ada aturan yang dilanggar (disertai daftar perbaikan), **400** jika isian bukan teks, **405** jika `pesan.php` dibuka langsung lewat alamat (GET), disertai header `Allow: POST`.

## Struktur folder

```
galeri-sepatu/
├── index.php               Beranda
├── katalog.php             Galeri kartu sepatu dan filter kategori (?kategori=)
├── detail.php              Detail sepatu dan form pesanan (POST ke pesan.php)
├── pesan.php               Pemeriksaan pesanan, hitung total, simpan, nota
├── database.sql            Tabel sepatu dan pesanan beserta 6 data contoh
├── admin/
│   ├── index.php           Daftar sepatu dengan tombol Ubah dan Hapus
│   ├── form.php            Form tambah/ubah sepatu sekaligus pemrosesannya
│   ├── hapus.php           Hapus sepatu beserta fotonya (POST)
│   ├── pesanan.php         Daftar pesanan masuk
│   └── pesanan-aksi.php    Ubah status atau hapus pesanan (POST)
├── includes/
│   ├── koneksi.php         Koneksi PDO ke MySQL
│   ├── fungsi.php          Aturan bersama: e(), rupiah(), angka(), batas ukuran dan harga
│   ├── header.php          <head> dan navigasi
│   ├── footer.php          Kaki halaman dan skrip
│   ├── kartu.php           Satu kartu sepatu
│   └── nav-pengelola.php   Menu halaman pengelola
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

**Form pesanan** (`detail.php` → `pesan.php`, metode POST)

| name | Kunci PHP | Aturan di server | Bantuan browser |
|---|---|---|---|
| `id_sepatu` (hidden) | `$_POST['id_sepatu']` | Angka, sepatunya harus ada | – |
| `ukuran` (radio) | `$_POST['ukuran']` | Di rentang ukuran sepatu itu | Ukuran di luar rentang dikunci (`disabled`), `required` |
| `jumlah` | `$_POST['jumlah']` | Bilangan bulat 1–5 | `type="number" min="1" max="5"` |
| `nama` | `$_POST['nama']` | Wajib, maksimal 60 karakter setelah `trim` | `required maxlength="60"` |
| `whatsapp` | `$_POST['whatsapp']` | 10–13 angka | `type="tel" pattern="[0-9]{10,13}"` |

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

`assets/js/script.js` berisi tiga hal: pratinjau total (harga × jumlah), pratinjau foto sebelum diunggah, dan konfirmasi sebelum menghapus. Semua aturan diulang di PHP. Uji JS-03 menunjukkan pesanan tetap diproses saat JavaScript dimatikan.

## Hasil uji

Lingkungan uji: PHP 8.3.6 built-in server, MariaDB 10.11, dan Google Chrome headless (Linux), 21 Desember 2026, 21 dari 21 uji lolos. Kami belum menjalankannya di XAMPP laptop, jadi ulangi empat kasus lembar bimbingan di XAMPP sebelum demo dan catat hasilnya di lembar.

**Kasus di lembar bimbingan**

| ID | Masukan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| T-01 Normal | Sneakers Kanvas, ukuran 41, jumlah 2 | Nota, total Rp370.000 | POST 200, nota PSN-0001, Rp370.000 | L |
| T-02 Batas | Ukuran 43 (batas atas), jumlah 5 | Tersimpan, total Rp925.000 | 200, Rp925.000 | L |
| T-03 Tidak valid | Ukuran 45, kunci dibuka di DevTools | Ditolak, ukuran tidak tersedia | 422, "Ukuran tidak tersedia. Pilih ukuran 39–43." | L |
| T-04 Layar kecil | Lebar 360 px | Galeri 1 kolom, tombol Pesan terlihat | Tanpa gulir samping (lebar 360 = 360), semua kartu di x = 12, tombol di x 29–331 | L |

Cara mengulang T-03: tekan F12, buka Elements, cari `id="ukuran-45"`, hapus atribut `disabled`, klik ukuran 45, lalu **Pesan sekarang**. Di tab Network, `pesan.php` berstatus 422.

**Uji tambahan**

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| B-01 | Jumlah 0 | Browser menahan kiriman | Ditahan, pesan bawaan browser muncul | L |
| S-01 | `pesan.php` dibuka lewat alamat (GET) | 405 | 405, `Allow: POST` | L |
| S-02 | `nama[]` dikirim sebagai array | 400 | 400, "Semua isian harus berupa teks." | L |
| S-03 | Nama spasi, WhatsApp 9 angka, jumlah 0 (dikirim tanpa browser) | 422, tiga kesalahan | 422, tiga butir | L |
| S-04 | Jumlah 2.5 dan 6 | 422 | 422, "Jumlah harus 1 sampai 5 pasang." | L |
| S-05 | Nama `<b>Rani</b>` | Tampil sebagai teks | Tercetak `&lt;b&gt;Rani&lt;/b&gt;` | L |
| JS-01 | Jumlah 2 pada Sneakers Kanvas | Pratinjau Rp370.000 | Rp370.000 | L |
| JS-02 | Memilih foto di form tambah | Pratinjau foto muncul | Muncul | L |
| JS-03 | JavaScript dimatikan, Sepatu Lari Ringan × 3 | Nota tetap muncul, Rp825.000 | Rp825.000 | L |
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
| C-10 | Ubah status pesanan | Diproses | Diproses | L |
| K-01 | Konsol browser | Tanpa galat | Tidak ada, selain status 422 yang memang disengaja | L |

## Tangkapan layar

| Berkas | Isi |
|---|---|
| `dokumentasi/tangkapan-layar/01-beranda.png` | Beranda |
| `02-katalog.png` | Katalog semua sepatu |
| `03-detail.png` | Detail Sneakers Kanvas, ukuran 41, pratinjau Rp370.000 |
| `04-nota.png` | Nota PSN-0001 |
| `05-tolak-ukuran-45.png` | Penolakan ukuran 45 (422) |
| `06-katalog-360px.png`, `07-detail-360px.png` | Tampilan layar 360 px |
| `08-pengelola-sepatu.png` | Daftar sepatu di halaman pengelola |
| `09-form-tambah.png` | Form tambah dengan pratinjau foto |
| `10-pesanan-masuk.png` | Daftar pesanan masuk |

## Keterbatasan

- Tanpa login, jadi halaman Pengelola bisa dibuka siapa saja di localhost.
- Tanpa keranjang, ongkir, dan pembayaran online. Satu pesanan berisi satu model sepatu.
- Menyegarkan halaman nota (F5) akan mengirim ulang pesanan. Browser biasanya meminta konfirmasi lebih dulu.
- Data dan harga sepatu adalah contoh.
- Hanya untuk lingkungan lokal (localhost).
