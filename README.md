# Sistem Penjualan Toko

Aplikasi web buat nyatet master barang, transaksi penjualan, detail transaksi, laporan, dan login — dibangun dengan PHP + CodeIgniter 3 (MVC) + MySQL, UI-nya Bootstrap 5.

Aplikasi ini saya buat khusus buat memenuhi Technical Test Kandidat IT (PHP – MySQL – CodeIgniter 3). Struktur database, tampilan, dan struktur program saya rapikan sendiri mengikuti requirement yang dikasih.

---

## 1. Fitur yang dikerjakan

### Wajib (Test 1)

| Fitur | Keterangan |
|---|---|
| **Master Barang** | Tambah, edit, hapus, list, cari, pagination. Field: Kode, Nama, Kategori, Harga, Stok, Satuan, Status |
| **Transaksi Penjualan** | Bisa pilih banyak barang dalam satu transaksi. Subtotal = Harga × Qty, Total = jumlah semua subtotal. Stok otomatis berkurang, dan sistem nolak kalau qty-nya lebih besar dari stok |
| **Detail Transaksi** | Halaman detail: no. transaksi, tanggal, daftar barang (harga, qty, subtotal), plus total |
| **Laporan** | Menampilkan no. transaksi, tanggal, dan total. Bisa difilter pakai periode tanggal dan no. transaksi. Ada ringkasan jumlah transaksi dan total penjualan |
| **Login** | Username + password, session, login–logout. Halaman transaksi dan laporan cuma bisa diakses user yang udah login |

### Bonus (Test 6)

Semua fitur bonus di requirement saya kerjain biar mantap:

- Dashboard statistik — total barang, stok, penjualan hari ini, grafik 7 hari terakhir, stok menipis, transaksi terbaru
- Export laporan ke Excel
- Cetak nota (halaman siap print)
- AJAX pencarian barang (autocomplete di halaman transaksi)
- Hak akses Admin dan Kasir
- Riwayat perubahan stok per barang
- Laporan barang terlaris (bisa difilter periode)
- Laporan penjualan per periode
- REST API sederhana buat data barang

---

## 2. Syarat lingkungan

| Kebutuhan | Keterangan |
|---|---|
| PHP | 5.6 ke atas. Udah saya tes di PHP 8.4 — ada penyesuaian kecil di `system/core/` biar kompatibel sama PHP 8.2+ |
| MySQL | 5.7+ / 8.0 |
| Server | Apache (mod_rewrite) atau PHP built-in server buat development |
| Browser | Chrome / Edge / Firefox |

> **Soal kompatibilitas PHP 8+**: CodeIgniter 3.1.13 aslinya bawaan deprecation warning di PHP 8.2+ (masalah dynamic property). File inti yang saya utak-atik: `system/core/Controller.php`, `system/core/URI.php`, `system/core/Router.php`, `system/core/Exceptions.php`, plus blok `error_reporting` di `index.php`.

---

## 3. Cara install

### Cara A — pakai Apache / XAMPP / MAMP / Laragon

1. Salin folder project ini ke direktori web server. Contoh: `htdocs/sistem-penjualan`.
2. Import database (bagian 4).
3. Pastikan `mod_rewrite` aktif — biar URL-nya bersih tanpa `index.php` (`.htaccess` sudah saya siapin di root).
4. Buka `http://localhost/sistem-penjualan`.

### Cara B — pakai PHP built-in server

```bash
cd sistem-penjualan
php -S localhost:8080 router.php
# buka http://localhost:8080
```

---

## 4. Konfigurasi database

1. Import file `sistem_penjualan.sql`:

   ```sql
   mysql -u root -p < sistem_penjualan.sql
   ```

   Atau lewat phpMyAdmin: import `sistem_penjualan.sql`.

2. Sesuaikan koneksi di `application/config/database.php`:

   ```php
   $db['default'] = array(
       'hostname' => 'localhost',
       'username' => 'root',
       'password' => '',
       'database' => 'sistem_penjualan',
       'dbdriver' => 'mysqli',
       'char_set' => 'utf8mb4',
       'dbcollat' => 'utf8mb4_unicode_ci',
       // ...
   );
   ```

3. `base_url` di `application/config/config.php` gw bikin auto-deteksi — dia ngikutin alamat web yang lagi kepake. Buat kondisi normal nggak perlu diutak-atik.

---

## 5. Akun login

Password disimpan pakai **bcrypt** (`password_hash`), jadi nggak ada yang keliatan baca-baca plaintext di database.

| Role | Username | Password | Bisa apa aja |
|---|---|---|---|
| Admin | `admin` | `admin123` | Semua: kelola barang, transaksi, laporan, export |
| Kasir | `kasir` | `kasir123` | Transaksi, laporan, lihat barang. Nggak bisa tambah/edit/hapus barang |

---

## 6. Struktur aplikasi (MVC)

```
.
├── application/
│   ├── config/
│   │   ├── autoload.php            # library & helper yang di-load otomatis
│   │   ├── config.php              # base_url, session, CSRF, dll
│   │   ├── database.php            # koneksi MySQL
│   │   └── routes.php              # default_controller = auth/login
│   ├── controllers/
│   │   ├── Auth.php                # login & logout (Test 1.E)
│   │   ├── Dashboard.php           # statistik (bonus)
│   │   ├── Product.php             # CRUD master barang + cari + pagination + riwayat stok
│   │   ├── Transaction.php         # transaksi, detail, nota, barang terlaris
│   │   ├── Report.php              # laporan + export excel
│   │   └── Api.php                 # REST API barang
│   ├── core/
│   │   └── MY_Controller.php       # base controller: require_login, require_role
│   ├── models/
│   │   ├── User_model.php          # autentikasi
│   │   ├── Category_model.php      # kategori
│   │   ├── Product_model.php       # CRUD + pencarian + kurangi stok atomik
│   │   ├── Transaction_model.php   # header + detail + laporan, dibungkus transaksi DB
│   │   └── Stock_history_model.php # riwayat stok
│   ├── helpers/
│   │   └── app_helper.php          # rupiah(), dll
│   └── views/
│       ├── auth/login.php
│       ├── dashboard/index.php
│       ├── product/index.php       # list barang
│       ├── product/form.php        # form tambah/edit barang
│       ├── product/stock_history.php
│       ├── transaction/
│       │   ├── list.php            # riwayat transaksi
│       │   ├── create.php          # form transaksi multi-barang
│       │   ├── detail.php          # detail transaksi
│       │   ├── nota.php            # cetak nota
│       │   └── best.php            # barang terlaris
│       ├── report/index.php        # laporan
│       └── template/               # header & footer (layout sidebar)
├── assets/
│   ├── css/app.css
│   ├── js/app.js
│   ├── js/transaction.js           # logika halaman transaksi (hitung, AJAX, submit)
│   └── vendor/                     # Bootstrap 5.3.3 & Bootstrap Icons (local)
├── system/                         # CodeIgniter 3 (ada penyesuaian buat PHP 8.2+)
├── screenshots/                    # screenshot aplikasi
├── router.php                      # router buat PHP built-in server
├── sistem_penjualan.sql            # database + data contoh
└── index.php
```

Penjelasan lengkap soal relasi tabel ada di **JAWABAN_TESTS.md**.

---

## 7. Isi tabel & relasinya (ringkas)

Ada 6 tabel: `users`, `categories`, `products`, `transactions`, `transaction_details`, `stock_histories`.

```
users 1 ──────< transactions 1 ──────< transaction_details >────── 1 products
                                          └────── 1 categories

products 1 ──────< stock_histories
```

- `users` — akun login (role admin/kasir, password bcrypt)
- `categories` — kategori barang
- `products` — master barang
- `transactions` — header transaksi (no, tanggal, total, kasir/penanggung jawab)
- `transaction_details` — isi transaksi (item per barang)
- `stock_histories` — jejak setiap perubahan stok

Kenapa desainnya begini dan gimana saya jaga stok nggak minus — dibahas lengkap di **JAWABAN_TESTS.md**.

---

## 8. REST API barang

Response-nya JSON. Nggak butuh autentikasi buat yang sekarang:

| Method | URL | Fungsi |
|---|---|---|
| GET | `/api/product` | List semua barang (opsional `?q=...` buat nyari) |
| GET | `/api/product/{id}` | Detail satu barang |
| GET | `/api/product/search?q=...` | Pencarian barang yang statusnya aktif |

Contoh:

```bash
curl http://localhost:8080/api/product/1
curl "http://localhost:8080/api/product?q=mouse"
```

---

## 9. Library / framework yang dipake

| Nama | Versi | Buat apa | Lokasi |
|---|---|---|---|
| CodeIgniter | 3.1.13 | Framework MVC | `system/` |
| Bootstrap | 5.3.3 | UI / layout | `assets/vendor/bootstrap/` |
| Bootstrap Icons | 1.11.3 | Ikon | `assets/vendor/bootstrap-icons/` |
| PHP `password_hash` | bcrypt | Hash password | — |

Selain itu nggak ada dependency lain — apa yang lo lihat di sini cukup buat jalan.

---

## 10. Screenshot

| | |
|---|---|
| **Login** | |
| ![Login](screenshots/01_login.png) | |
| **Dashboard** | |
| ![Dashboard](screenshots/02_dashboard.png) | |
| **Master Barang** | |
| ![Master Barang](screenshots/03_master_barang.png) | |
| **Form Barang** | |
| ![Form Barang](screenshots/04_form_barang.png) | |
| **Transaksi Baru** | |
| ![Transaksi Baru](screenshots/05_transaksi_baru.png) | |
| **Detail Transaksi** | |
| ![Detail Transaksi](screenshots/06_detail_transaksi.png) | |
| **Laporan** | |
| ![Laporan](screenshots/07_laporan.png) | |

---

## 11. Hal-hal keamanan yang saya tanam

1. **CSRF protection aktif** — semua form pakai token otomatis.
2. Session di-regenerate; cookie session dijamin `HttpOnly` + `SameSite`.
3. Password di-hash bcrypt, nggak pernah plaintext.
4. Input divalidasi (form_validation) dan query pakai Query Builder/parameter binding — jadi nichek dari SQL injection.
5. Harga di transaksi **diambil ulang dari database** pas simpan, bukan percaya sama yang dikirim klien.
6. Aksi sensitif dibatasi pakai role (`require_role('admin')`).

---

Terima kasih udah baca sampai sini. Kalau ada yang kurang bisa langsung ditanyain —
khususnya soal desain database dan transaksi DB-nya, itu dua bagian yang paling saya perhatiin.