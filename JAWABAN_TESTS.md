# Jawaban Test — Database & Logic, Debugging, Pengembangan

## TEST 2 — DATABASE & LOGIC

### Bentuk struktur tabelnya

Permintaannya cuma butuh 4 tabel: user, barang, transaksi, dan detail transaksi. Tapi pas saya gambar-gambarin kebutuhan di kepala, saya ngerasa masih kurang. Gimana caranya nanti mau liat riwayat stok kalau ada komplen "stok kok berkurang?" Dan laporan barang terlaris itu ngambil datanya darimana? Jadi saya tambah dua tabel lagi — `categories` buat kategori barang, dan `stock_histories` buat catatan tiap perubahan stok. Total 6 tabel, semuanya InnoDB biar foreign key-nya beneran jalan, dan pakai `utf8mb4` biar aman buat karakter apa aja.

### Relasi antar tabel

Kira-kira gambarnya gini:

```
users 1 ──────< transactions 1 ──────< transaction_details >────── 1 products
                                          └────── 1 categories

products 1 ──────< stock_histories
```

Saya jelasin satu-satu kenapa disusun begini:

- **users → transactions**. Satu user bisa ngebuat banyak transaksi. Tiap transaksi saya tempelin siapa usernya, biar nanti kalau ditanya "penjualan paling banyak siang ini itu siapa sih?" tinggal filter dari situ.
- **transactions → transaction_details**. Ini inti buat fitur "satu transaksi banyak barang". Header transaksi pegang data yang sifatnya umum doang — nomor, tanggal, total. Nah isi barangnya dipecah satu-satu ke tabel detail. Jadi nyimpan 3 barang = 1 baris header + 3 baris detail. Satu transaksi ya otomatis bisa banyak barang.
- **transaction_details → products**. Satu barang bisa kepake di banyak transaksi. Yang saya catet di detail itu harga *saat transaksi terjadi* (snapshot), bukan harga terbaru dari master. Soalnya kalau besok harga barang saya naikin, transaksi kemarin nggak boleh ikut berubah — datanya harus apa adanya waktu itu.
- **categories → products**. Kategori saya pisahin ke tabel sendiri biar penulisannya konsisten (nggak ada "Elektronik" di satu produk terus "elektronik" di produk lain) dan gampang difilter.
- **products → stock_histories**. Setiap stok berubah — barang masuk, kejual, atau diedit manual — selalu tercatat. Ini yang jadi jejak kalau nanti ada selisih stok di lapangan.

### Primary key & foreign key

| Tabel | Primary Key | Foreign Key | Ngacu ke |
|---|---|---|---|
| `users` | `id` | — | — |
| `categories` | `id` | — | — |
| `products` | `id` | `category_id` | `categories.id` |
| `transactions` | `id` | `user_id` | `users.id` |
| `transaction_details` | `id` | `transaction_id` | `transactions.id` |
| | | `product_id` | `products.id` |
| `stock_histories` | `id` | `product_id` | `products.id` |

Dibilangin juga, saya pasang unique key di `users.username`, `products.code`, `categories.name`, dan `transactions.invoice_no`. Maksudnya biar perlindungan duplikat itu udah ada di level database, bukan cuma ngegantungin validasi di aplikasi doang. Kalau ada data nyasar tau-tau dobel, database-nya yang nolak — bukan saya yang mikirin satu-satu di kode.

### Caranya biar stok nggak pernah minus

Ini bagian yang saya paling seriusin, karena cegah minus itu gampang ditulis di requirement tapi rawan bobol pas lagi rame-rame jualan. Saya pasang tiga lapis pengaman:

1. **Cek di aplikasi dulu.** Sebelum nyimpen, saya intip stoknya sekarang, terus bandingin sama qty yang mau dijual. Ini lapis yang paling dangkal — masih bisa dilewatin kalau diakses bersamaan, makanya ada lapis berikutnya.
2. **Lapis utama: kurangi stok pakai satu query atomik.**
   ```sql
   UPDATE products
      SET stock = stock - ?
    WHERE id = ? AND stock >= ?;
   ```
   Intinya baris produk itu cuma bakal ke-update kalau stoknya masih cukup buat qty itu. Kalau hasil update-nya 0 baris, artinya stok kurang, langsung saya rollback semua. Karena ini cuma satu statement, urusan "siapa yang dapet duluan" itu MySQL yang jagain — dua kasir yang jual barang sama di detik yang sama nggak akan bisa dua-duanya lolos kalau stoknya cuma cukup buat satu.
3. **Kunci barisnya.** Di dalam transaksi, saya baca stoknya pakai `SELECT ... FOR UPDATE`. Baris ini kekunci sampai transaksi selesai, jadi proses lain yang mau sentuh barang yang sama diharuskan nunggu. Ini buat mencegah *race condition* yang sering bikin stok aneh.

Lapis terakhir, kolom `stock` saya bikin `INT UNSIGNED`. Ini bonus — secara bawaan database aja udah mustahil negatif, jadi kalau semua lapis di atas kelewat, masih ada safety net terakhir.

### Kok bisa satu transaksi banyak barang

Ini dapet dari desain header–detail yang tadi. Waktu simpan, saya insert satu baris ke `transactions`, terus loop semua barang yang kepilih buat dimasukin satu-satu ke `transaction_details`. Total dihitung dari `SUM(subtotal)` semua detail. Mau lihat detailnya tinggal query `WHERE transaction_id = ?`. Konsepnya sederhana, tapi ini pola standar relasi 1:N yang emang paling masuk akal.

### Gimana datanya tetap konsisten kalau prosesnya gagal di tengah

Saya bungkus semua proses simpan dalam satu transaksi database — begin, commit, rollback. Bukan cuma nge-insert, terus selesai. Ini urutannya:

```
mulai transaksi
  insert header transaksi
  buat tiap barang:
      kunci baris produk (FOR UPDATE)
      kurangi stok (dengan jaminan stock >= qty)
      insert detail transaksi
      insert riwayat stok
  update total di header
kalau ada error di mana aja:
      rollback semuanya
baru commit kalau lancar semua
```

Contohnya, misal barang ke-5 di transaksi ternyata stoknya kurang padahal barang 1–4 sudah ke-insert. Dengan rollback, barang 1–4 yang sudah keproses ikut batal — header batal, stok balik, riwayat nggak jadi. Hasilnya nggak akan pernah ada transaksi yang cuma punya header doang tanpa detail, atau stok yang kejual tapi transaksinya nggak kesimpen. Ini inti dari atomicity: semuanya sukses bareng atau gagal bareng.

---

## TEST 3 — DEBUGGING

```php
public function save()
{
    $data = [
        'name'  => $this->input->post('name'),
        'price' => $this->input->post('price'),
        'stock' => $this->input->post('stock')
    ];

    $this->db->insert('products', $data);

    redirect('product');
}
```

Kode ini kalau dicoba manual sih keliatan jalan, tapi begitu dipakein production langsung kerasa rapuhnya. Ini yang menurut saya perlu dibenerin, diurutin dari yang paling ngefek:

### 1. Input langsung dicomot tanpa validasi

`name`, `price`, `stock` diambil mentah dari `$_POST`. Bayangin aja user isi harga kosong, atau isi stok pakai huruf, atau isi stok negatif. Semua itu bakal masuk database tanpa nolak. Padahal `price` kolomnya `DECIMAL` dan `stock` itu `INT` — datanya nggak valid itu bisa bikin query sendiri yang error. Ini yang paling sering bikin data kotor di production, dan biasanya ketemu belakangan pas orang mulai heran "kok ada harga minus di laporan?"

### 2. Hasil insert nggak pernah dicek

Selesai insert langsung `redirect('product')`, tanpa tau tadi beneran kesimpen atau nggak. Kalau query-nya gagal — misalnya gara-gara input yang tadi — user tetap diarahkan ke halaman list kayak nggak ngapa-ngapain. Padahal datanya hilang. Ini yang bikin debugging susah, karena error-nya ditelan diam-diam.

### 3. Formnya nggak dilindungi CSRF, inputnya nggak di-XSS

Kalau form ini dipasang, harusnya pakai `form_open()` biar CSRF token nempel otomatis — tapi dari kode ini nggak keliatan itu ada. Input yang masuk juga disimpen mentah tanpa XSS cleaning. Buat aplikasi yang dibuka banyak orang, dua hal ini wajib, dan CI3 sebenarnya udah menyediain — tinggal dinyalain. Nggak ada alasan buat ngingetin.

### 4. Siapa aja bisa manggil

Method ini nggak ngecek user sudah login atau bukan. Kalau URL-nya bocor, orang yang nggak punya akses tinggal nge-POST dari luar dan datanya kepake. Di production, ini setara naro pintu kebun tanpa kunci.

### 5. User nggak dikasih kabar hasilnya

Semua path ujungnya `redirect('product')`. Nggak ada bedanya antara berhasil dan gagal. Pengalaman user-nya buntu — dia nggak tau datanya masuk atau nggak.

### Versi yang sudah saya benerin

```php
public function save()
{
    // 1) Pastikan yang akses beneran user yang login
    if ( ! $this->session->userdata('logged_in'))
    {
        redirect('auth/login');
    }

    // 2) Validasi semua field sebelum masuk DB
    $this->load->library('form_validation');
    $this->form_validation->set_rules('name', 'Nama', 'trim|required|max_length[100]|xss_clean');
    $this->form_validation->set_rules('price', 'Harga', 'trim|required|numeric|greater_than_equal_to[0]');
    $this->form_validation->set_rules('stock', 'Stok', 'trim|required|integer|greater_than_equal_to[0]');

    if ($this->form_validation->run() === FALSE)
    {
        $this->session->set_flashdata('error', validation_errors());
        redirect('product/create');
    }

    // 3) Query builder otomatis nge-escape, jadi aman dari SQL injection
    $data = array(
        'name'  => $this->input->post('name', TRUE),   // TRUE = sekalian di-xss_clean
        'price' => (float) $this->input->post('price'),
        'stock' => (int) $this->input->post('stock'),
    );

    // 4) Bungkus transaksi + cek hasilnya, jangan asal redirect
    $this->db->trans_start();
    $this->db->insert('products', $data);
    $inserted = $this->db->affected_rows();
    $this->db->trans_complete();

    if ($inserted > 0)
    {
        $this->session->set_flashdata('success', 'Produk berhasil disimpan.');
    }
    else
    {
        $this->session->set_flashdata('error', 'Gagal menyimpan produk.');
    }

    redirect('product');
}
```

Intinya cuma lima hal: **input divalidasi, output di-bersihin, hasilnya dicek, user dikasih tau, dan aksesnya diamankan.** Denger-denger simpel, tapi kelima itu yang sering banget kelupaan di kode-kode larik beginian.

---

## TEST 5 — PERTANYAAN PENGEMBANGAN (laporan lambat setelah 100.000 transaksi)

Kalau ada komplen laporan makin lemot, kebiasaan saya bukan langsung ngoprek-ngoprek query — tapi cari dulu di mana gerak-geriknya. Karena sering banget pas dibongkar, yang lambat ternyata bukan query utamanya, tapi query yang kepanggil berkali-kali dalam satu halaman, atau filter yang nggak nyentuh index sama sekali. Jadi urutan kerja saya: **profil dulu, baru ngutak-ngatik**. Setelahnya kira-kira begini rencana per sisi:

### Database & Query

- Jangan `SELECT *` kalau cuma butuh beberapa kolom — ngurangin beban I/O yang kesannya kecil tapi kalau x100.000 kali jadi kerasa.
- Buat laporan yang agresif sama jutaan baris, solusi paling manjur itu **tabel agregat**. Misal `sales_daily` yang di-update tiap transaksi masuk. Laporannya nanti tinggal baca tabel kecil ini, bukan ngehitung ulang seluruh transaksi setiap halaman dibuka.
- Kebiasaan yang wajib: sebelum mikir optimasi, `EXPLAIN` dulu query-nya. Dari situ keliatan jelas query itu jalan lewat index atau malah full scan semua baris.

### Index

- Ini biasanya biang keladi paling gede. Kolom yang kepake di `WHERE`, `JOIN`, `ORDER BY`, `GROUP BY` itu harus ke-index:
  - `transactions.transaction_date` — buat filter periode, sering banget dilupain padahal paling dipake.
  - `transaction_details.transaction_id` dan `product_id` — buat join.
  - `products.name`, `products.status` — buat pencarian.
- Kalau pencariannya `LIKE '%kata%'`, tabahin: `%` di depan itu musuh index, MySQL tetap harus scan dari awal. Buat kasus gini lebih enak pindah ke **FULLTEXT index**.
- Kalau polanya cocok, pakai **composite index** gabungan kolom yang sering muncul bareng, misal `(transaction_date, status)`.

### Pagination

- `LIMIT 90000, 20` itu keliatan sepele tapi menyesatkan — MySQL harus baca 90.020 baris dulu, terus buang 90.000. Buat dataset segede ini lebih cocok **keyset/seek pagination**: `WHERE transaction_date < ? ORDER BY transaction_date DESC LIMIT 20`. Halaman berikutnya cukup bawa posisi terakhir yang keliatan.
- Batasi isi per halaman (20–50 baris) dan jangan pernah ngambil semua data sekali jalan.
- Jadikan filter tanggal sebagai bagian alur laporan, bukan fitur opsional. Kalau user bisa milih "dari tanggal A ke B", cakupan data ketarik jadi kecil dari awal.

### CodeIgniter

- Matiin `save_queries` di production (`$db['default']['save_queries'] = FALSE;`). Ini setting debugging yang nyimpen semua query di memori — di production cuma buang-buang RAM.
- Buat laporan yang datanya jarang berubah, nyalain **query caching** bawaan CI (`$this->db->cache_on()`).
- Angka ringkasan kayak total penjualan nggak perlu real-time-kece-kece. Cached 30–60 detik aja udah cukup buat dashboard dan laporan.
- Kalau ada yang emang berat, misal generate report besar, geser ke **background job** (cron). Usernya nggak perlu nunggu halaman kebuka sambil server ngitung.

### Server / Performance

- Nyalain **OPcache**. Gratis, gampang, tapi efeknya gede.
- Sesiuaikan `innodb_buffer_pool_size` dengan ukuran data — jangan dibiarin default terus.
- Kalau traffic udah gede, pisahin **master buat nulis, slave buat baca**. Laporan baca dari slave, transaksi tulis di master. Dua-duanya nggak saling ganggu.
- Terakhir, yang paling penting: **siapin 100.000 baris data uji di staging dan ukur sebelum–sesudah**. Optimasi tanpa angka pembanding itu cuma ngeraba-ngeraba.