# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Website Landing Page dan Dashboard Admin Toko Roti Irakic

**Versi:** 1.0  
**Status:** Draft kebutuhan sistem  
**Jenis proyek:** Kerja Praktik  
**Nama proyek:** Pengembangan Website Landing Page Toko Roti Irakic

---

# 1. Pendahuluan

## 1.1 Latar Belakang

Toko Roti Irakic merupakan usaha yang bergerak di bidang penjualan roti dan kue yang berlokasi di Kota Palembang. Saat ini, kegiatan penjualan dilakukan melalui toko fisik dan media sosial TikTok. Toko Irakic juga menggunakan Shopee sebagai salah satu saluran penjualan produknya.

Dibutuhkan sebuah website yang dapat menjadi pusat informasi resmi Toko Roti Irakic. Website ini akan memudahkan calon pelanggan untuk mengenal toko, melihat produk, mengetahui informasi harga dan ketersediaan produk, serta menemukan saluran pembelian yang tersedia.

Website akan dilengkapi dengan halaman administrasi agar pemilik atau admin dapat mengelola informasi dan konten tanpa harus mengubah kode program secara langsung.

## 1.2 Tujuan Proyek

1. Membangun landing page yang menampilkan profil, katalog produk, promosi, testimoni, dan informasi kontak Toko Roti Irakic.
2. Menyediakan akses langsung menuju toko dan produk Irakic di Shopee.
3. Membangun dashboard admin untuk mengelola konten website.
4. Memastikan website dapat digunakan pada perangkat ponsel, tablet, dan laptop.
5. Memastikan fitur website berjalan sesuai kebutuhan melalui pengujian.
6. Menerapkan keamanan pada autentikasi, pengelolaan data, dan akses administrasi.

## 1.3 Target Pengguna

**Pengunjung**
- Calon pelanggan yang ingin mengetahui informasi toko.
- Pelanggan yang ingin melihat katalog dan harga produk.
- Pengunjung yang ingin melanjutkan pembelian melalui Shopee.

**Admin**
- Pemilik toko atau pihak yang diberikan akses untuk mengelola website.
- Admin yang bertugas memperbarui produk, informasi toko, promosi, dan testimoni.

---

# 2. Ruang Lingkup Proyek

## 2.1 Fitur yang Termasuk dalam Proyek

- Landing page publik.
- Katalog dan detail produk.
- Pencarian, filter kategori, dan pengurutan harga.
- Pengelolaan variasi produk.
- Pengelolaan kategori.
- Pengelolaan profil dan informasi toko.
- Pengelolaan promosi.
- Pengelolaan produk unggulan.
- Pengelolaan testimoni.
- Tombol WhatsApp, TikTok, media sosial, Google Maps, dan Shopee.
- Dashboard admin.
- Autentikasi admin.
- Ringkasan data dan grafik dashboard.
- Validasi input dan pengujian Black Box.

## 2.2 Fitur di Luar Ruang Lingkup

Fitur berikut tidak dikembangkan dalam proyek ini:

- Keranjang belanja.
- Checkout dan transaksi pembayaran.
- Sistem pembayaran online.
- Pengelolaan pengiriman.
- Pengelolaan jumlah stok atau inventaris.
- Integrasi API Shopee.
- Sinkronisasi harga otomatis dari Shopee.
- Laporan transaksi dan pendapatan.
- Registrasi akun admin secara publik.
- Fitur lupa password.
- Pengaturan pembagian hak akses berdasarkan jabatan.
- Hosting, domain, dan deployment.

Pembelian tetap dilakukan melalui Shopee. Website hanya memberikan informasi dan mengarahkan pelanggan ke saluran pembelian tersebut.

---

# 3. Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 12 |
| Bahasa pemrograman | PHP |
| Template frontend | Blade |
| CSS Framework | Bootstrap 5 |
| Database | MySQL |
| Lingkungan lokal | XAMPP |
| Autentikasi | Laravel Fortify dengan tampilan Blade khusus |
| Pengujian | Black Box Testing |

### 3.1 Ketentuan Pengembangan

- Menggunakan struktur dan fitur bawaan Laravel sebanyak mungkin.
- Menggunakan Blade untuk menyusun halaman.
- Menggunakan Bootstrap 5 untuk komponen dan responsivitas.
- Menggunakan MySQL untuk penyimpanan data.
- Menggunakan migration dan Eloquent ORM untuk pengelolaan database.
- Menggunakan library yang masih dipelihara dan memiliki dokumentasi resmi.

### 3.2 Autentikasi

Laravel Fortify dipertimbangkan sebagai solusi autentikasi backend. Tampilan halaman login dapat dibuat menggunakan Blade dan Bootstrap 5 agar konsisten dengan desain website.

Implementasi akhir harus disesuaikan dengan kompatibilitas Laravel 12 dan dependensi yang digunakan.

---

# 4. Kebutuhan Fungsional

## 4.1 Landing Page

Landing page merupakan halaman publik yang dapat diakses tanpa login.

Halaman disusun dalam satu halaman panjang (single-page landing page) dengan navigasi yang mengarah ke bagian tertentu.

Urutan bagian halaman:

1. Navbar.
2. Hero banner.
3. Profil toko.
4. Produk unggulan.
5. Katalog produk.
6. Promosi.
7. Testimoni pelanggan.
8. Kontak dan lokasi.
9. Footer.

### 4.1.1 Navbar

Menampilkan:
- Logo dan nama toko.
- Navigasi menuju bagian halaman.
- Tombol atau tautan menuju katalog.
- Tautan menuju Shopee.

### 4.1.2 Hero Banner

Menampilkan:
- Foto banner utama.
- Headline atau judul utama.
- Slogan toko.
- Tombol ajakan untuk melihat katalog atau menuju Shopee.

Konten dapat diubah melalui dashboard admin.

### 4.1.3 Profil Toko

Menampilkan:
- Nama dan deskripsi toko.
- Sejarah singkat atau cerita berdirinya Irakic.
- Keunggulan produk Irakic.
- Informasi singkat mengenai produk yang dijual.

Konten dapat diperbarui melalui dashboard admin.

Foto toko bukan persyaratan wajib pada bagian profil.

### 4.1.4 Produk Unggulan

Menampilkan produk yang dipilih admin sebagai produk unggulan.

Admin dapat:
- Memilih produk yang akan ditampilkan.
- Mengubah pilihan produk unggulan.
- Menghapus produk dari daftar unggulan.

Produk unggulan harus berasal dari data produk yang sudah tersimpan.

### 4.1.5 Katalog Produk

Katalog menampilkan produk dalam bentuk grid card.

Informasi pada kartu produk:
- Foto produk.
- Nama produk.
- Harga.
- Status ketersediaan.
- Tombol untuk melihat detail.

Fitur katalog:
- Pencarian berdasarkan nama produk.
- Filter berdasarkan kategori.
- Pengurutan harga dari terendah ke tertinggi.
- Pengurutan harga dari tertinggi ke terendah.

Produk yang berstatus aktif ditampilkan kepada pengunjung. Produk tidak aktif disembunyikan dari katalog publik.

### 4.1.6 Detail Produk

Detail produk ditampilkan menggunakan modal atau popup Bootstrap, bukan halaman terpisah.

Informasi yang ditampilkan:
- Foto utama produk.
- Nama produk.
- Deskripsi.
- Kategori.
- Harga.
- Variasi produk dan harga setiap variasi.
- Status ketersediaan.
- Tombol pembelian melalui Shopee.

Tombol Shopee mengarahkan pengunjung ke URL produk yang telah dimasukkan admin.

### 4.1.7 Promosi

Menampilkan informasi promosi yang dikelola admin.

Informasi promosi dapat mencakup:
- Judul promosi.
- Deskripsi.
- Gambar promosi.
- Informasi atau periode promosi apabila diperlukan.

Promosi dapat ditambahkan, diubah, dan dihapus melalui dashboard.

### 4.1.8 Testimoni

Menampilkan testimoni pelanggan yang dimasukkan oleh admin.

Informasi:
- Nama pelanggan.
- Isi testimoni.

Tidak disediakan formulir untuk pengunjung mengirimkan testimoni secara langsung.

### 4.1.9 Kontak dan Lokasi

Menampilkan:
- Tombol WhatsApp.
- Nomor kontak.
- Alamat lengkap toko.
- Lokasi Google Maps.
- Jam operasional.
- Tautan TikTok.
- Tautan media sosial lainnya.
- Tautan toko Shopee.

Seluruh informasi kontak yang termasuk dalam pengelolaan konten dapat diperbarui admin.

### 4.1.10 Tombol Tambahan

- WhatsApp: membuka percakapan dengan nomor toko.
- TikTok: membuka akun TikTok Irakic.
- Shopee: membuka halaman toko Shopee.
- Back to Top: mengembalikan pengunjung ke bagian paling atas halaman.

---

## 4.2 Dashboard Admin

Dashboard hanya dapat diakses oleh admin yang telah berhasil login.

### 4.2.1 Autentikasi Admin

Fitur:
- Login menggunakan email atau identitas akun yang ditentukan dan password.
- Logout.
- Proteksi halaman dashboard.
- Pembatasan percobaan login.
- Tidak tersedia registrasi publik.
- Tidak tersedia fitur lupa password pada versi proyek ini.

Akun admin dibuat oleh pengembang melalui proses administrasi database atau mekanisme internal yang aman.

Sistem mendukung lebih dari satu akun admin, tetapi pada pengaturan awal hanya dibuat satu akun.

Semua admin memiliki hak akses penuh. Tidak ada pembagian peran admin utama dan admin biasa.

### 4.2.2 Ringkasan Dashboard

Dashboard menampilkan empat kartu ringkasan:

1. Total produk.
2. Total produk aktif.
3. Total kategori.
4. Total testimoni.

### 4.2.3 Grafik Dashboard

Dashboard memiliki dua grafik:

**Grafik 1 — Jumlah Produk Berdasarkan Kategori**

Menampilkan jumlah produk pada setiap kategori.

**Grafik 2 — Status Produk**

Menampilkan perbandingan jumlah produk aktif dan tidak aktif.

Grafik tidak menampilkan pendapatan atau penjualan karena transaksi berlangsung di Shopee dan tidak tersedia data transaksi dari sistem ini.

---

# 5. Pengelolaan Data oleh Admin

## 5.1 Pengelolaan Produk

Admin dapat:
- Menambahkan produk.
- Melihat daftar produk.
- Mengubah informasi produk.
- Menghapus produk.
- Mengaktifkan atau menonaktifkan produk.
- Mengatur status ketersediaan.
- Mengatur produk unggulan.

### Data Produk

| Field | Keterangan |
|---|---|
| Nama produk | Nama produk |
| Foto utama | Satu foto utama produk |
| Deskripsi | Penjelasan produk |
| Harga | Harga dasar produk |
| Kategori | Kategori produk |
| URL Shopee | Tautan produk di Shopee |
| Status publikasi | Aktif atau tidak aktif |
| Ketersediaan | Tersedia atau tidak tersedia |
| Produk unggulan | Penanda produk unggulan |

Harga dimasukkan secara manual oleh admin. Tidak ada sinkronisasi harga otomatis dari Shopee.

Foto diunggah langsung dari perangkat admin, baik ponsel maupun komputer.

### 5.1.1 Status Produk

Terdapat dua status yang berbeda:

**Status publikasi**
- Aktif: produk ditampilkan kepada pengunjung.
- Tidak aktif: produk tidak ditampilkan, tetapi data tetap tersimpan.

**Status ketersediaan**
- Tersedia: produk dapat dipesan melalui saluran pembelian yang tersedia.
- Tidak tersedia: produk ditampilkan dengan keterangan tidak tersedia.

Status ketersediaan bukan sistem inventaris. Website tidak menghitung jumlah stok.

## 5.2 Variasi Produk

Produk tertentu memiliki variasi, misalnya pilihan rasa.

Admin dapat:
- Menambahkan variasi.
- Mengubah nama variasi.
- Mengatur harga masing-masing variasi.
- Menghapus variasi.

Harga variasi dapat ditentukan secara bebas oleh admin.

Untuk versi awal, URL Shopee disimpan pada produk utama. Jika setiap variasi ternyata memiliki tautan Shopee berbeda, kebutuhan tersebut perlu dikonfirmasi sebelum implementasi.

## 5.3 Pengelolaan Kategori

Admin dapat:
- Menambahkan kategori.
- Mengubah kategori.
- Menghapus kategori.

Kategori awal berfokus pada produk roti, tetapi sistem harus memungkinkan penambahan kategori lain pada kemudian hari.

Contoh kategori tambahan dapat berupa pempek atau kopi.

**Aturan penghapusan kategori:** kategori tidak dapat dihapus selama masih digunakan oleh produk. Admin harus memindahkan produk ke kategori lain atau menghapus produk terkait terlebih dahulu.

## 5.4 Pengelolaan Konten Toko

Admin dapat mengubah:

- Nama toko dan logo.
- Headline dan slogan.
- Foto hero banner.
- Deskripsi atau profil toko.
- Sejarah singkat toko.
- Keunggulan produk.
- Informasi singkat produk yang dijual.
- Nomor WhatsApp dan kontak.
- Alamat dan lokasi Google Maps.
- Jam operasional.
- Link TikTok dan media sosial lainnya.
- Link toko Shopee.

## 5.5 Pengelolaan Promosi

Admin dapat:
- Menambahkan promosi.
- Mengubah promosi.
- Menghapus promosi.
- Mengunggah gambar promosi.

## 5.6 Pengelolaan Testimoni

Admin dapat:
- Menambahkan testimoni.
- Mengubah nama pelanggan.
- Mengubah isi testimoni.
- Menghapus testimoni.

## 5.7 Pengelolaan Produk Unggulan

Admin dapat memilih produk yang ingin ditampilkan pada bagian produk unggulan.

Produk yang dinonaktifkan tidak boleh ditampilkan sebagai produk unggulan di halaman publik.

---

# 6. Kebutuhan Non-Fungsional

## 6.1 Responsivitas

Website harus dapat digunakan dengan baik pada:

- Ponsel.
- Tablet.
- Laptop atau komputer.

Tampilan katalog, navigasi, modal produk, formulir admin, dan dashboard harus menyesuaikan ukuran layar.

## 6.2 Kemudahan Penggunaan

- Navigasi harus mudah dipahami.
- Informasi produk harus mudah ditemukan.
- Formulir admin harus memiliki label yang jelas.
- Pesan berhasil dan gagal harus mudah dipahami.
- Pengelolaan konten tidak mengharuskan admin mengubah kode program.

## 6.3 Keamanan

Keamanan menjadi persyaratan penting dalam pengembangan sistem.

### Autentikasi dan Password
- Password harus disimpan menggunakan mekanisme hashing yang aman dari Laravel.
- Password tidak boleh disimpan dalam bentuk teks biasa.
- Halaman dashboard harus dilindungi middleware autentikasi.
- Percobaan login harus dibatasi untuk mengurangi risiko brute force.
- Sesi pengguna harus dikelola dengan aman.

### Perlindungan Input
- Seluruh input admin harus melalui validasi backend.
- Data yang ditampilkan harus ditangani dengan mekanisme escaping Blade.
- Query database harus menggunakan Eloquent atau parameter binding.
- Hindari penggunaan query mentah yang menggabungkan input pengguna secara langsung.

### Perlindungan Formulir
- Formulir yang mengubah data harus dilindungi CSRF.
- Hak akses harus diperiksa pada setiap operasi pengelolaan data.
- Pengunjung tidak boleh menjalankan operasi CRUD.

### Keamanan Upload
- Memeriksa tipe dan ekstensi file.
- Membatasi ukuran file.
- Membatasi jenis gambar yang diperbolehkan.
- Nama file penyimpanan sebaiknya dibuat oleh sistem.
- File yang tidak sesuai harus ditolak.
- File tidak boleh dieksekusi sebagai kode program.

### Konfigurasi dan Pemeliharaan
- Kredensial database dan APP_KEY disimpan dalam konfigurasi lingkungan.
- File `.env` tidak boleh dipublikasikan ke repositori.
- Dependensi harus berasal dari sumber tepercaya.
- Library harus diperiksa kompatibilitas dan pemeliharaannya.
- Pembaruan keamanan dependensi perlu diperhatikan.
- Data sensitif tidak boleh ditampilkan pada pesan error publik.

Catatan: keamanan tidak dapat dijamin hanya dengan menggunakan library. Implementasi, konfigurasi, pembaruan, dan pengujian tetap harus dilakukan dengan benar.

## 6.4 Performa

- Gambar perlu dioptimalkan agar tidak terlalu besar.
- Daftar produk sebaiknya menggunakan pagination apabila jumlah data meningkat.
- Query database harus dibuat efisien.
- Halaman tidak boleh memuat data yang tidak diperlukan.

## 6.5 Kompatibilitas

Website harus dapat digunakan melalui browser modern, terutama Google Chrome dan Microsoft Edge.

---

# 7. Aturan Validasi Data

Validasi diterapkan pada sisi backend, bukan hanya pada tampilan formulir.

## 7.1 Validasi Produk

- Nama produk wajib diisi.
- Harga wajib berupa angka.
- Harga tidak boleh negatif.
- Kategori wajib dipilih.
- Foto utama wajib diunggah ketika membuat produk.
- URL Shopee wajib memiliki format URL yang valid.
- Deskripsi harus sesuai batas panjang yang ditetapkan.

## 7.2 Validasi Gambar

Format yang diperbolehkan:
- JPG.
- JPEG.
- PNG.
- WebP.

Ukuran maksimal file perlu ditentukan pada tahap implementasi berdasarkan kebutuhan dan kemampuan lingkungan server.

## 7.3 Validasi Variasi

- Nama variasi wajib diisi.
- Harga variasi harus berupa angka.
- Harga variasi tidak boleh negatif.

## 7.4 Validasi Kategori

- Nama kategori wajib diisi.
- Nama kategori tidak boleh kosong.
- Kategori yang masih digunakan produk tidak dapat dihapus.

## 7.5 Validasi Konten

- Field penting seperti nama toko dan headline tidak boleh kosong.
- Nomor WhatsApp harus memiliki format yang dapat digunakan.
- URL media sosial dan Shopee harus valid.
- Input yang tidak sesuai harus menghasilkan pesan kesalahan.

---

# 8. Rancangan Antarmuka dan Identitas Visual

## 8.1 Konsep Desain

Menggunakan konsep modern minimalis dengan sentuhan premium bakery.

Karakter desain:
- Bersih.
- Hangat.
- Elegan.
- Menonjolkan foto produk.
- Tidak terlalu ramai dengan elemen dekoratif.

## 8.2 Warna

Palet warna awal yang direkomendasikan berdasarkan banner Irakic:

| Warna | Kode | Penggunaan |
|---|---|---|
| Maroon | #761F2B | Warna utama dan tombol |
| Cream | #F5EBDD | Latar belakang |
| Gold | #D9A441 | Aksen dan elemen pendukung |

Kode warna merupakan rekomendasi awal dan dapat disesuaikan dengan identitas visual resmi toko.

## 8.3 Tata Letak

Landing page menggunakan satu halaman panjang dengan navigasi menuju setiap bagian.

Katalog menggunakan grid card yang responsif.

Detail produk menggunakan modal.

Dashboard menggunakan layout admin yang memiliki navigasi untuk setiap modul pengelolaan.

---

# 9. Rancangan Struktur Data Database

Struktur berikut merupakan rancangan awal entitas database. Nama tabel dan kolom dapat disesuaikan ketika proses implementasi.

## 9.1 Tabel `users`

Menyimpan akun admin.

| Field | Keterangan |
|---|---|
| id | Primary key |
| name | Nama admin |
| email | Email akun |
| password | Password dalam bentuk hash |
| created_at | Waktu pembuatan |
| updated_at | Waktu perubahan |

Tidak ada registrasi publik. Semua akun yang dibuat merupakan akun admin dengan hak akses penuh.

## 9.2 Tabel `categories`

Menyimpan kategori produk.

| Field | Keterangan |
|---|---|
| id | Primary key |
| name | Nama kategori |
| created_at | Waktu pembuatan |
| updated_at | Waktu perubahan |

## 9.3 Tabel `products`

Menyimpan informasi produk.

| Field | Keterangan |
|---|---|
| id | Primary key |
| category_id | Relasi kategori |
| name | Nama produk |
| image | Lokasi foto |
| description | Deskripsi produk |
| price | Harga dasar |
| shopee_url | Link produk Shopee |
| publication_status | Aktif atau tidak aktif |
| availability_status | Tersedia atau tidak tersedia |
| is_featured | Penanda produk unggulan |
| created_at | Waktu pembuatan |
| updated_at | Waktu perubahan |

## 9.4 Tabel `product_variations`

Menyimpan variasi produk.

| Field | Keterangan |
|---|---|
| id | Primary key |
| product_id | Relasi produk |
| name | Nama variasi |
| price | Harga variasi |
| created_at | Waktu pembuatan |
| updated_at | Waktu perubahan |

## 9.5 Tabel `store_settings`

Menyimpan informasi toko dan konfigurasi konten landing page.

Data yang dapat disimpan:
- Nama toko.
- Logo.
- Headline.
- Slogan.
- Hero banner.
- Deskripsi toko.
- Sejarah toko.
- Keunggulan produk.
- Informasi produk.
- WhatsApp.
- Alamat.
- Google Maps.
- Jam operasional.
- TikTok.
- Media sosial.
- Link toko Shopee.

## 9.6 Tabel `promotions`

Menyimpan informasi promosi.

| Field | Keterangan |
|---|---|
| id | Primary key |
| title | Judul promosi |
| description | Deskripsi |
| image | Gambar promosi |
| created_at | Waktu pembuatan |
| updated_at | Waktu perubahan |

## 9.7 Tabel `testimonials`

Menyimpan testimoni pelanggan.

| Field | Keterangan |
|---|---|
| id | Primary key |
| customer_name | Nama pelanggan |
| content | Isi testimoni |
| created_at | Waktu pembuatan |
| updated_at | Waktu perubahan |

### Relasi Data

- Satu kategori dapat memiliki banyak produk.
- Satu produk memiliki satu kategori.
- Satu produk dapat memiliki banyak variasi.
- Satu promosi disimpan sebagai data tersendiri.
- Satu testimoni disimpan sebagai data tersendiri.
- Informasi toko disimpan pada tabel pengaturan.

Penghapusan kategori yang masih memiliki produk harus dicegah melalui validasi aplikasi dan aturan relasi database yang sesuai.

---

# 10. Alur Penggunaan Sistem

## 10.1 Alur Pengunjung

1. Pengunjung membuka website Irakic.
2. Pengunjung melihat hero banner dan informasi toko.
3. Pengunjung dapat membaca profil toko.
4. Pengunjung melihat produk unggulan.
5. Pengunjung membuka katalog.
6. Pengunjung dapat mencari, memfilter, dan mengurutkan produk.
7. Pengunjung memilih produk untuk melihat detail.
8. Pengunjung menekan tombol Shopee.
9. Pengunjung diarahkan ke halaman produk Shopee untuk melanjutkan pembelian.

## 10.2 Alur Admin

1. Admin membuka halaman login.
2. Admin memasukkan email dan password.
3. Sistem memvalidasi akun.
4. Jika benar, admin diarahkan ke dashboard.
5. Admin dapat melihat ringkasan dan grafik.
6. Admin memilih menu pengelolaan.
7. Admin menambah, mengubah, atau menghapus data.
8. Sistem melakukan validasi.
9. Sistem menyimpan perubahan dan menampilkan pemberitahuan hasil operasi.
10. Admin dapat logout setelah selesai.

---

# 11. Pengujian Sistem

Metode pengujian yang digunakan adalah **Black Box Testing**.

Pengujian berfokus pada kesesuaian fungsi berdasarkan input dan output sistem, tanpa harus memeriksa kode internal.

## 11.1 Pengujian Autentikasi

- Login dengan akun yang benar.
- Login dengan password salah.
- Login dengan email yang tidak terdaftar.
- Akses dashboard tanpa login.
- Logout.
- Pembatasan percobaan login.

## 11.2 Pengujian Produk

- Menambahkan produk.
- Mengubah produk.
- Menghapus produk.
- Mengunggah gambar.
- Mengisi harga tidak valid.
- Mengosongkan field wajib.
- Mengubah status aktif dan tidak aktif.
- Mengubah status ketersediaan.
- Mengatur produk unggulan.

## 11.3 Pengujian Variasi

- Menambahkan variasi.
- Mengubah variasi.
- Menghapus variasi.
- Memasukkan harga variasi tidak valid.

## 11.4 Pengujian Kategori

- Menambahkan kategori.
- Mengubah kategori.
- Menghapus kategori yang tidak digunakan.
- Mencoba menghapus kategori yang masih digunakan produk.

## 11.5 Pengujian Konten

- Mengubah profil toko.
- Mengubah logo dan banner.
- Mengubah kontak.
- Mengubah alamat dan lokasi.
- Mengelola promosi.
- Mengelola testimoni.

## 11.6 Pengujian Landing Page

- Menampilkan produk aktif.
- Menyembunyikan produk tidak aktif.
- Menampilkan label produk tidak tersedia.
- Membuka modal detail produk.
- Melakukan pencarian.
- Memfilter kategori.
- Mengurutkan harga.
- Mengarahkan tombol Shopee.
- Mengarahkan tombol WhatsApp.
- Mengarahkan tautan TikTok dan media sosial.
- Menguji navigasi dan Back to Top.

## 11.7 Pengujian Responsivitas

Pengujian dilakukan pada:
- Ponsel.
- Tablet.
- Laptop atau komputer.

---

# 12. Kriteria Keberhasilan

Proyek dinyatakan memenuhi kebutuhan apabila:

1. Landing page menampilkan informasi toko dan katalog produk dengan benar.
2. Pengunjung dapat mencari dan memfilter produk.
3. Pengunjung dapat melihat detail dan variasi produk.
4. Pengunjung dapat diarahkan ke Shopee.
5. Admin dapat login dan logout.
6. Admin dapat mengelola seluruh data sesuai hak aksesnya.
7. Admin dapat mengunggah dan memperbarui gambar.
8. Dashboard menampilkan ringkasan dan dua grafik yang disepakati.
9. Sistem menolak input yang tidak sesuai aturan validasi.
10. Halaman administrasi terlindungi dari akses tanpa autentikasi.
11. Website dapat digunakan pada ponsel, tablet, dan laptop.
12. Fungsi utama lulus pengujian Black Box sesuai skenario yang telah ditetapkan.

---

# 13. Risiko dan Hal yang Perlu Dikonfirmasi

Beberapa hal perlu dipastikan sebelum implementasi agar sistem tidak dibangun berdasarkan asumsi yang keliru.

| No. | Hal yang perlu dikonfirmasi | Catatan |
|---|---|---|
| 1 | Alamat lengkap toko | Bab 1 menggunakan Jl. Jenderal Ahmad Yani Lorong Amilin No. 200, sedangkan informasi banner menggunakan Jl. A. Yani Lorong Amilin No. 200. |
| 2 | Nomor WhatsApp | Nomor 083802765390 perlu dikonfirmasi kembali kepada pemilik. |
| 3 | Akun TikTok | Nama akun Irakic_Bakery perlu dikonfirmasi kembali. |
| 4 | Link Shopee | Link toko dan link setiap produk perlu disediakan oleh pemilik/admin. |
| 5 | Variasi produk | Rancangan awal menggunakan satu link Shopee pada produk utama. Perlu dikonfirmasi apakah variasi memiliki link berbeda. |
| 6 | Batas ukuran gambar | Nilai maksimal akan ditentukan saat implementasi. |
| 7 | Informasi promosi | Perlu ditentukan apakah promosi menggunakan tanggal mulai dan berakhir atau hanya konten biasa. |
| 8 | Isi profil toko | Sejarah, keunggulan, dan deskripsi produk perlu disediakan atau disetujui pemilik. |

---

# 14. Catatan Konsistensi dengan Proposal Bab 1

Ada satu hal penting yang harus diperbaiki pada proposal KP.

Pada bagian ruang lingkup Bab 1 sebelumnya, halaman admin masih ditulis sebagai fitur yang dibuat "jika dibuat". Berdasarkan hasil wawancara, dashboard admin sekarang sudah menjadi kebutuhan pasti.

Karena itu, ruang lingkup Bab 1 perlu diperbarui menjadi:

**Sistem yang dikembangkan mencakup landing page publik dan dashboard admin untuk mengelola produk, kategori, informasi toko, promosi, serta testimoni.**

Selain itu, pastikan tujuan, rumusan masalah, dan ruang lingkup proposal tetap konsisten dengan PRD ini.

---

# 15. Penutup

PRD ini menjadi pedoman kebutuhan pengembangan website Toko Roti Irakic. Pengembangan dilakukan berdasarkan kebutuhan pemilik toko dengan fokus pada penyajian informasi, katalog produk, pengelolaan konten, dan pengarahan pembelian ke Shopee.

Sistem tidak menggantikan Shopee sebagai platform transaksi, melainkan menjadi media informasi resmi yang menghubungkan calon pelanggan dengan saluran penjualan Irakic.

Setiap fitur dikembangkan sesuai ruang lingkup proyek, dengan memperhatikan kemudahan penggunaan, responsivitas, keamanan, dan kemudahan pemeliharaan.