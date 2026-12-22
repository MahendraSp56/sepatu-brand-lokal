# Galeri Sepatu Lokal

Web ini galeri jual beli sepatu buatan perajin lokal. Pembeli memasukkan beberapa sepatu ke keranjang lalu mengirim satu pesanan; PHP memeriksa ulang setiap sepatu dan menghitung totalnya dari harga di database. Pengelola masuk dengan username dan password untuk menambah, mengubah, dan menghapus sepatu serta memproses pesanan.

Versi 22 Desember 2026 menambahkan pilihan warna dengan foto per warna, akun pembeli berisi data diri, halaman Pengaturan berikon roda gigi (pintu masuk Pengelola sekarang ada di sini), dan kaki halaman berisi alamat, kontak, serta media sosial.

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

- **Beranda:** sepatu terbaru tampil sebagai label kotak sepatu dengan deret ukuran 35–46 dan daftar warnanya, lalu kategori, sepatu baru masuk, dan cara memesan.
- **Katalog:** kartu sepatu (foto, nama, pembuat, harga, bulatan warna, status, ukuran) dengan filter kategori. Urutan katalog mengikuti halaman Pengaturan.
- **Detail sepatu:** pilihan warna yang langsung mengganti foto sepatu, penggaris ukuran yang hanya membuka ukuran tersedia, jumlah 1–5 pasang, pratinjau subtotal, dan tombol **Masukkan keranjang**.
- **Keranjang:** daftar sepatu pilihan lengkap dengan warna dan fotonya, ubah jumlah, hapus, total, lalu form nama dan nomor WhatsApp. Warna yang berbeda menjadi baris yang berbeda.
- **Nota pesanan:** satu nota berisi semua sepatu di keranjang beserta warna, ukuran, subtotal, dan total, tersimpan di tabel `pesanan` dan `pesanan_item`.
- **Akun pembeli:** daftar akun dengan data diri (nama, email, WhatsApp, jenis kelamin, tanggal lahir, alamat, kota, kode pos), masuk, keluar, dan halaman Profil untuk mengubah data diri, mengganti password, serta melihat riwayat pesanan. Pembeli yang sudah masuk tidak perlu mengetik nama dan nomor lagi di keranjang. Belanja tanpa akun tetap bisa.
- **Pengaturan (ikon roda gigi di menu):** status akun, urutan katalog (terbaru, harga termurah, harga termahal, nama A–Z), sembunyikan sepatu Pre-order, ukuran favorit yang langsung terpilih di halaman detail, kosongkan keranjang, dan bagian **Pengelola**.
- **Pengelola (wajib masuk, dibuka dari Pengaturan):** tambah, ubah, dan hapus sepatu dengan unggah foto warna utama, halaman **Warna** untuk menambah atau menghapus warna lain beserta fotonya, daftar pesanan masuk (isi pesanan dengan warna, akun pemesan, ubah status, hapus), dan tombol Keluar.
- **Kaki halaman:** alamat toko, jam buka, kontak WhatsApp, email, Instagram, dan TikTok. Semua data ini diambil dari `includes/kontak.php`.

## Teknologi

HTML5, CSS (Bootstrap 5.3.9 dan `style.css`), JavaScript, PHP 8 dengan PDO dan sesi PHP, serta MySQL atau MariaDB dari XAMPP. Bootstrap dan huruf Barlow Condensed (lisensi OFL) ada di folder `assets`, jadi tampilan tetap utuh tanpa internet.

## Cara menjalankan (XAMPP)

1. Di Command Prompt, jalankan `cd C:\xampp\htdocs`, lalu `git clone https://github.com/MahendraSp56/sepatu-brand-lokal.git`. Tanpa git, unduh ZIP dari GitHub dan ekstrak ke `C:\xampp\htdocs\sepatu-brand-lokal`.
2. Buka XAMPP Control Panel, lalu klik **Start** pada Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih `database.sql`, lalu klik **Import**. Database `galeri_sepatu` dibuat bersama 6 sepatu contoh (17 warna), satu akun pengelola, dan satu akun pembeli contoh.
4. Buka **`http://localhost/sepatu-brand-lokal/`**.
5. Untuk halaman Pengelola, klik ikon roda gigi di menu, lalu **Masuk pengelola**. Username **admin**, password **galeri123**.
6. Untuk mencoba akun pembeli, klik **Masuk** di menu. Email **rani@example.com**, password **pembeli123**. Akun baru juga bisa dibuat lewat **Daftar**.
7. Jika user atau password MySQL berbeda dari bawaan XAMPP (`root` tanpa password), ubah `includes/koneksi.php`.

Mengimpor ulang `database.sql` mengembalikan data contoh, akun admin, dan akun pembeli contoh, lalu menghapus semua pesanan dan akun pembeli lain, jadi cocok untuk merapikan data sebelum demo. Jangan membuka berkas lewat `file:///` karena PHP tidak akan berjalan.

Alamat, nomor WhatsApp, email, dan akun media sosial di kaki halaman masih data contoh. Ganti isinya di `includes/kontak.php`. Selama `"tautan"` bernilai `false`, kontak tampil sebagai teks biasa; ubah menjadi `true` setelah datanya benar-benar milik toko supaya kontak bisa diklik.

Untuk mengganti password admin, buat hash baru di Shell XAMPP dengan `php -r "echo password_hash('passwordbaru', PASSWORD_DEFAULT);"`, lalu tempel hasilnya ke kolom `password_hash` di tabel `pengguna` lewat phpMyAdmin.

## Alur data: form, sesi, PHP, MySQL, nota

Ditelusuri dengan kasus normal:

1. **Detail sepatu:** di `detail.php?id=1` pembeli memilih warna Merah (warna utama), ukuran 41, dan jumlah 2. JavaScript menampilkan pratinjau subtotal Rp370.000. Jika pembeli memilih warna Hitam, foto berganti ke foto sepatu hitam dan alamat menjadi `detail.php?id=1&warna=1`.
2. **Masuk keranjang:** `POST /keranjang-aksi.php` dengan payload `aksi=tambah&id_sepatu=1&id_warna=0&ukuran=41&jumlah=2`. `id_warna=0` berarti warna utama. PHP memeriksa bahwa warna itu milik sepatu ini, ukuran ada di rentang database (39–43), dan jumlah 1–5, lalu menyimpan baris `1-0-41` di `$_SESSION["keranjang"]` dan membalas 303 ke `keranjang.php`.
3. **Keranjang:** `keranjang.php` membaca sesi, mengambil harga terbaru dari tabel `sepatu`, dan menampilkan subtotal serta total.
4. **Kirim pesanan:** `POST /pesan.php` dengan payload `nama=Rani&whatsapp=081234567890`. Harga dan isi pesanan tidak ikut dikirim browser; PHP mengambilnya dari sesi dan database, lalu memeriksa ulang setiap baris.
5. **Simpan:** dalam satu transaksi, PHP menyimpan satu baris ke `pesanan` (total 370.000, `id_pelanggan` terisi jika pembeli sedang masuk) dan satu baris per sepatu ke `pesanan_item` beserta salinan nama warnanya, lalu mengosongkan keranjang.
6. **Respons:** status 200 dan nota PSN-0001 dengan total Rp370.000.

Status lain: **422** jika ada aturan yang dilanggar (disertai daftar perbaikan), **400** jika isian bukan teks, **405** jika `pesan.php`, `keranjang-aksi.php`, atau `keluar.php` dibuka langsung lewat alamat (GET), disertai header `Allow: POST`, dan **401** jika password pengelola atau password akun pembeli salah.

## Struktur folder

```
sepatu-brand-lokal/
├── index.php               Beranda
├── katalog.php             Galeri kartu sepatu dan filter kategori (?kategori=)
├── detail.php              Detail sepatu dan form pilih ukuran (POST ke keranjang-aksi.php)
├── keranjang-aksi.php      Tambah, ubah jumlah, dan hapus isi keranjang (POST)
├── keranjang.php           Isi keranjang dan form data pemesan (POST ke pesan.php)
├── pesan.php               Pemeriksaan ulang, hitung total, simpan, nota
├── daftar.php              Form daftar akun pembeli beserta data diri
├── masuk.php               Form masuk akun pembeli
├── profil.php              Data diri, ganti password, dan riwayat pesanan
├── keluar.php              Keluar dari akun pembeli (POST)
├── pengaturan.php          Halaman Pengaturan (ikon roda gigi): akun, katalog, keranjang, Pengelola
├── database.sql            Tabel pengguna, pelanggan, sepatu, warna_sepatu, pesanan, pesanan_item, dan data contoh
├── admin/
│   ├── masuk.php           Form masuk pengelola
│   ├── keluar.php          Keluar dari halaman pengelola (POST)
│   ├── index.php           Daftar sepatu dengan tombol Ubah, Warna, dan Hapus
│   ├── form.php            Form tambah/ubah sepatu dan warna utamanya sekaligus pemrosesannya
│   ├── warna.php           Tambah dan hapus warna lain beserta fotonya
│   ├── hapus.php           Hapus sepatu beserta semua warna dan fotonya (POST)
│   ├── pesanan.php         Daftar pesanan masuk beserta isinya
│   └── pesanan-aksi.php    Ubah status atau hapus pesanan (POST)
├── includes/
│   ├── koneksi.php         Koneksi PDO ke MySQL
│   ├── fungsi.php          Aturan bersama: e(), rupiah(), angka(), warna, foto, pengaturan, data diri
│   ├── sesi.php            Sesi PHP, wajibMasuk(), pelanggan(), jumlahKeranjang()
│   ├── keranjang.php       isiKeranjang(): isi keranjang dengan harga dan warna dari database
│   ├── kontak.php          Alamat, kontak, dan media sosial toko untuk kaki halaman
│   ├── form-data-diri.php  Isian data diri untuk form Daftar dan Profil
│   ├── header.php          <head> dan navigasi dengan ikon roda gigi Pengaturan
│   ├── footer.php          Kaki halaman dan skrip
│   ├── kartu.php           Satu kartu sepatu
│   └── nav-pengelola.php   Menu halaman pengelola dan tombol Keluar
├── assets/
│   ├── css/                bootstrap.min.css, style.css
│   ├── js/                 bootstrap.bundle.min.js, script.js
│   ├── fonts/              Barlow Condensed dan lisensinya
│   └── img/ikon.svg        Ikon tab browser
├── uploads/                Foto sepatu per warna (17 foto contoh dan foto yang diunggah)
└── dokumentasi/
    └── tangkapan-layar/    Tangkapan layar hasil uji
```

## Nama field HTML dan kunci PHP

**Form pilih ukuran** (`detail.php` → `keranjang-aksi.php`, metode POST)

| name | Kunci PHP | Aturan di server | Bantuan browser |
|---|---|---|---|
| `aksi` (hidden) | `$_POST['aksi']` | `tambah`, `ubah`, atau `hapus` | – |
| `id_sepatu` (hidden) | `$_POST['id_sepatu']` | Angka, sepatunya harus ada | – |
| `id_warna` (radio) | `$_POST['id_warna']` | `0` untuk warna utama, atau id warna di `warna_sepatu` milik sepatu ini | `required`, warna utama sudah terpilih |
| `ukuran` (radio) | `$_POST['ukuran']` | Di rentang ukuran sepatu itu | Ukuran di luar rentang dikunci (`disabled`), `required` |
| `jumlah` | `$_POST['jumlah']` | Bilangan bulat 1–5, gabungan di keranjang tetap maksimal 5 per ukuran | `type="number" min="1" max="5"` |

**Form keranjang** (`keranjang.php` → `keranjang-aksi.php`): `aksi=ubah` dengan `kunci` (misalnya `1-0-41`, yaitu sepatu-warna-ukuran) dan `jumlah`, atau `aksi=hapus` dengan `kunci`. Halaman Pengaturan mengirim `aksi=kosongkan`.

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
| `warna` | `$_POST['warna']` | Nama warna utama, wajib, maksimal 30 karakter, tidak sama dengan warna lain sepatu itu |
| `kode_warna` (color) | `$_POST['kode_warna']` | Kode `#RRGGBB` untuk bulatan warna |
| `foto` | `$_FILES['foto']` | Foto warna utama. JPG atau PNG (dicek dari isi berkas), maksimal 2 MB, wajib saat tambah |
| `id` (hidden, saat ubah) | `$_POST['id']` | Sepatunya harus ada |

**Form warna** (`admin/warna.php`, metode POST, `enctype="multipart/form-data"`): `aksi=tambah` dengan `nama` (wajib, maksimal 30 karakter, belum dipakai sepatu itu), `kode_hex` (`#RRGGBB`), dan `foto` (wajib, aturan sama dengan form sepatu). Satu sepatu paling banyak punya 5 warna lain. `aksi=hapus` dengan `id_warna` menghapus warna beserta fotonya; warna utama tidak bisa dihapus dari sini.

**Form daftar dan profil** (`daftar.php`, `profil.php`, metode POST)

| name | Aturan di server |
|---|---|
| `nama` | Wajib, maksimal 60 karakter |
| `email` | Email yang sah, maksimal 100 karakter, belum dipakai akun lain (huruf besar dan kecil dianggap sama) |
| `whatsapp` | 10–13 angka |
| `jenis_kelamin` | Kosong, Laki-laki, atau Perempuan |
| `tanggal_lahir` | Kosong, atau tanggal yang sah sebelum hari ini |
| `alamat`, `kota`, `kode_pos` | Boleh kosong; maksimal 200 dan 60 karakter, kode pos 5 angka |
| `password`, `ulangi_password` | Saat daftar: 8–72 karakter dan keduanya sama |
| `password_lama`, `password_baru`, `ulangi_password` | Di profil, hanya diperiksa jika password baru diisi; password lama harus cocok |

**Form masuk pembeli** (`masuk.php`): `email` dan `password`, dicocokkan dengan `password_verify()`. `lanjut=keranjang` mengembalikan pembeli ke keranjang setelah masuk; nilai lain diabaikan.

**Form pengaturan** (`pengaturan.php`): `aksi=simpan` dengan `urutan` (terbaru, termurah, termahal, atau nama), `sembunyikan_po` (`1` atau tidak dikirim), dan `ukuran_favorit` (kosong atau 35–46). `aksi=bawaan` menghapus cookie pengaturan.

## Peran JavaScript

`assets/js/script.js` berisi empat hal: pratinjau subtotal (harga × jumlah) di halaman detail, penggantian foto saat warna dipilih (beserta alamat `?warna=`), pratinjau foto sebelum diunggah, dan konfirmasi sebelum menghapus atau mengosongkan keranjang. Semua aturan diulang di PHP. Uji JS-03 menunjukkan keranjang dan pesanan tetap diproses saat JavaScript dimatikan, dan uji W-06 menunjukkan alamat `?warna=` tetap menampilkan foto warna itu tanpa JavaScript.

## Keamanan sederhana

- Password pengelola dan password akun pembeli disimpan sebagai hash `password_hash()`, dan ID sesi diganti setelah berhasil masuk.
- Semua kueri memakai prepared statement PDO, dan semua teks dari pengguna dicetak lewat `htmlspecialchars()`.
- Cookie sesi memakai `HttpOnly` dan `SameSite=Lax`. Cookie pengaturan juga, dan isinya diperiksa ulang setiap kali dibaca.
- Urutan katalog (`ORDER BY`) hanya diambil dari daftar tetap `URUTAN_KATALOG`, tidak pernah dari teks kiriman browser.
- Tujuan setelah masuk akun hanya `profil.php` atau `keranjang.php`, jadi alamat tujuan tidak bisa diarahkan ke situs lain.
- Harga tidak pernah diambil dari browser. Keranjang di sesi hanya menyimpan id sepatu, id warna, ukuran, dan jumlah, dan server memeriksa bahwa warna itu memang milik sepatunya.

## Hasil uji

Lingkungan uji: PHP 8.3.6 built-in server, MariaDB 10.11, dan Google Chrome headless (Linux), 22 Desember 2026. Semua 30 uji antarmuka, 25 uji fitur baru (warna, akun, pengaturan, kaki halaman), dan 7 uji permintaan langsung lolos. Versi ini juga sudah berjalan di XAMPP laptop. Sebelum demo, impor ulang `database.sql`, lalu ulangi empat kasus lembar bimbingan di XAMPP dan catat hasilnya di lembar.

**Kasus di lembar bimbingan**

| ID | Masukan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| T-01 Normal | Sneakers Kanvas (warna utama Merah), ukuran 41, jumlah 2 | Nota, total Rp370.000 | Masuk keranjang (303), POST pesan.php 200, nota Rp370.000 | L |
| T-02 Batas | Ukuran 43 (batas atas), jumlah 5 | Tersimpan, total Rp925.000 | 200, Rp925.000 | L |
| T-03 Tidak valid | Ukuran 45, kunci dibuka di DevTools | Ditolak, ukuran tidak tersedia | 422, "Ukuran tidak tersedia. Pilih ukuran 39–43." | L |
| T-04 Layar kecil | Lebar 360 px | Galeri 1 kolom, tombol terlihat | Tanpa gulir samping di katalog, detail, dan keranjang (lebar 360 = 360); tombol di x 29–331 | L |

Cara mengulang T-03: tekan F12, buka Elements, cari `id="ukuran-45"`, hapus atribut `disabled`, klik ukuran 45, lalu **Masukkan keranjang**. Di tab Network, `keranjang-aksi.php` berstatus 422.

**Keranjang**

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| KR-01 | Sneakers Kanvas 41 × 2 dan Pantofel Kulit 42 × 1 | Satu nota dua baris, Rp720.000 | Keranjang 2 baris, menu menunjukkan 3; nota 200, 2 baris, Rp720.000 | L |
| KR-02 | Sneakers Kanvas Merah 41: sudah 4, tambah 2 | Ditolak | 422, "Maksimal 5 pasang per warna dan ukuran..." | L |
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
| F-01 | Filter kategori Formal | Hanya sepatu Formal | Pantofel Kulit, Loafer Suede | L |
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

**Pilihan warna**

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| W-01 | Pilih warna Hitam di detail Sneakers Kanvas | Foto, nama warna, dan alamat ikut berganti | Foto `sneakers-kanvas-merah.jpg` menjadi `sneakers-kanvas-hitam.jpg`, "Warna: Hitam", alamat `?id=1&warna=1` | L |
| W-02 | Masukkan Hitam ukuran 41 | Keranjang menulis warna dan memakai foto warnanya | 303, "Warna Hitam, ukuran 41", foto hitam | L |
| W-03 | Ukuran 41 warna Hitam, lalu warna Merah | Dua baris terpisah | 2 baris, Rp370.000 | L |
| W-04 | Kirim pesanan dua warna | Nota menulis warna tiap baris | "Warna Hitam, ukuran 41" dan "Warna Merah, ukuran 41" | L |
| W-05 | `id_warna` milik sepatu lain dikirim tanpa browser | Ditolak | 422, "Warna tidak tersedia untuk sepatu ini..." | L |
| W-06 | JavaScript mati, buka `detail.php?id=1&warna=1` | Foto dan pilihan warna dari server | Foto hitam, Hitam terpilih | L |
| W-07 | Pengelola menambah warna Ungu Uji dengan foto, lalu menghapusnya | Muncul di toko, lalu hilang beserta fotonya | Pratinjau foto muncul, warna tampil di detail, setelah dihapus warna dan berkasnya hilang | L |
| W-08 | Kartu katalog Sneakers Kanvas | Bulatan warna dan jumlah warna | 3 bulatan, "3 warna" | L |
| W-09 | Halaman Pesanan masuk | Warna dan akun pemesan tampil | "warna Hitam", "Akun budi@example.com", "Tanpa akun" | L |

**Akun pembeli**

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| A-01 | Daftar akun Budi Santoso dengan data diri lengkap | Akun dibuat, langsung masuk ke Profil | `profil.php`, "Akun berhasil dibuat. Selamat datang!", menu berubah menjadi Profil | L |
| A-02 | Daftar lagi dengan `BUDI@example.com` | Ditolak | 422, "Email ini sudah terdaftar..." | L |
| A-03 | Pesan saat masuk sebagai Budi | Data pemesan terisi otomatis, pesanan muncul di riwayat | Nama dan nomor terisi, PSN-0002 muncul di Riwayat pesanan | L |
| A-04 | Ubah kota menjadi Kendal, sekali dengan password lama salah | Ditolak dulu, lalu tersimpan | 422 "Password lama salah...", lalu "Data diri disimpan.", kota Kendal | L |
| A-05 | Keluar dari akun, lalu buka Profil | Diarahkan ke form masuk | "Anda sudah keluar dari akun.", `masuk.php` | L |
| A-06 | Masuk dengan password salah, lalu benar | 401, lalu masuk | 401, lalu `profil.php` | L |

**Pengaturan dan kaki halaman**

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| P-01 | Lihat menu dan beranda | Ada ikon roda gigi, tidak ada Pengelola | Menu: Beranda, Katalog, Keranjang, Masuk, ikon Pengaturan | L |
| P-02 | Urutan Harga termurah | Katalog urut dari harga terendah | Sandal Tali Anyam (Rp95.000) paling atas, harga naik | L |
| P-03 | Sembunyikan Pre-order | Tidak ada sepatu Pre-order | 4 sepatu, semua Tersedia | L |
| P-04 | Ukuran favorit 41 | Langsung terpilih di detail | Ukuran 41 terpilih | L |
| P-05 | Kembalikan ke bawaan | Urutan Terbaru, Pre-order tampil lagi | "Urutan: Terbaru.", 6 model | L |
| P-06 | Kosongkan keranjang dari Pengaturan | Keranjang kosong | "Keranjang dikosongkan." | L |
| P-07 | Pengaturan, Masuk pengelola, admin / galeri123 | Masuk ke Data sepatu | Data sepatu, ikon Pengaturan aktif | L |
| P-08 | Menu di layar 360 px | Roda gigi bersama tulisan Pengaturan | "Pengaturan", lebar 360 = 360 | L |
| KH-01 | Kaki halaman | Alamat, kontak, media sosial, tanpa teks proyek akhir | Alamat, jam buka, dua kontak WhatsApp, email, Instagram, TikTok | L |
| KH-02 | Konsol browser selama uji fitur baru | Tanpa galat | Tidak ada | L |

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
| `15-pilih-warna.png` | Detail Sneakers Kanvas setelah memilih warna Hitam |
| `16-warna-pengelola.png` | Halaman Warna di Pengelola |
| `17-daftar-akun.png` | Form daftar akun pembeli |
| `18-profil.png` | Profil: data diri dan riwayat pesanan |
| `19-pengaturan.png` | Halaman Pengaturan |
| `20-menu-360px.png` | Menu di layar 360 px dengan ikon roda gigi |

## Keterbatasan

- Hanya satu akun pengelola, tanpa batas percobaan login, baik untuk pengelola maupun pembeli.
- Belum ada fitur lupa password untuk akun pembeli.
- Form belum memakai token CSRF; perlindungannya baru dari cookie `SameSite=Lax`.
- Keranjang tersimpan di sesi, jadi hilang saat sesi browser berakhir. Pengaturan katalog tersimpan di cookie browser masing-masing, bukan di akun.
- Semua warna satu sepatu memakai harga dan rentang ukuran yang sama, dan belum ada stok per warna.
- Tanpa ongkir dan pembayaran online. Penjual mengurus pembayaran lewat WhatsApp.
- Data dan harga sepatu adalah contoh. Foto warna lain dibuat dengan mewarnai ulang foto warna utama, dan alamat serta kontak di kaki halaman juga data contoh.
- Hanya untuk lingkungan lokal (localhost).
