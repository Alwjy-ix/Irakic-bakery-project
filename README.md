# Website Landing Page & Dashboard Admin — Toko Roti Irakic

Aplikasi web resmi **Toko Roti Irakic** (Palembang) yang dikembangkan menggunakan **Laravel 12**, **Blade**, **Bootstrap 5**, **Chart.js**, **Laravel Fortify**, dan **MySQL** berdasarkan dokumen [prd/toko-roti.md](prd/toko-roti.md).

## Fitur Utama

### 1. Landing Page Publik (`/`)
- **Navbar** responsif dengan logo, navigasi per bagian, tautan ke katalog, dan tautan toko Shopee.
- **Hero** dengan foto produk roti, headline, slogan, jam operasional dari pengaturan toko, serta tombol ajakan ke katalog & Shopee.
- **Profil Toko** berisi deskripsi, sejarah singkat, keunggulan produk, dan informasi produk yang dijual.
- **Produk Unggulan** yang dipilih oleh admin (hanya produk aktif yang ditampilkan).
- **Katalog Produk** dengan pencarian nama produk, filter kategori, pengurutan harga (termurah/termahal), pagination, dan label ketersediaan.
- **Modal Detail Produk** (Bootstrap 5 Modal) yang menampilkan foto, deskripsi, kategori, harga, variasi produk interaktif beserta harganya, status ketersediaan, serta tombol pembelian menuju Shopee.
- **Promosi & Testimoni Pelanggan** yang dikelola penuh dari dashboard admin.
- **Kontak & Lokasi** beserta tombol WhatsApp, TikTok, media sosial lain, Google Maps, jam operasional, dan tombol *Back to Top*.

### 2. Dashboard Admin (`/admin`)
- **Autentikasi Laravel Fortify** (`/login`, `/logout`) dengan tampilan Blade & Bootstrap 5, pembatasan percobaan login (5x/menit), tanpa registrasi publik dan tanpa fitur lupa password sesuai PRD.
- **Ringkasan Dashboard**: 4 kartu statistik (Total Produk, Total Produk Aktif, Total Kategori, Total Testimoni) serta 2 grafik Chart.js (Jumlah Produk Berdasarkan Kategori dan Status Produk).
- **Kelola Produk & Variasi**: CRUD produk, unggah gambar tervalidasi (`jpg`, `jpeg`, `png`, `webp`), toggle status publikasi (`aktif`/`tidak aktif`), status ketersediaan (`tersedia`/`tidak tersedia`), penanda produk unggulan, serta tambah/ubah/hapus variasi harga produk.
- **Kelola Kategori**: CRUD kategori dengan proteksi agar kategori yang masih digunakan oleh produk tidak dapat dihapus.
- **Kelola Promosi & Testimoni**: CRUD promosi (termasuk unggah gambar & periode) dan testimoni pelanggan.
- **Kelola Konten & Profil Toko**: Ubah nama toko, logo, headline, slogan, profil, sejarah, keunggulan, kontak WhatsApp, alamat, Google Maps, jam operasional, dan tautan media sosial/Shopee.

## Cara Menjalankan Secara Lokal (XAMPP)

1. Pastikan layanan **MySQL** pada XAMPP aktif.
2. Salin `.env.example` menjadi `.env` (jika belum ada) dan pastikan konfigurasi database mengarah ke MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=irakic_bakery
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan perintah berikut jika belum dijalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm install
   npm run build
   ```
   Jika aplikasi menampilkan `MissingAppKeyException`, pastikan `.env` memiliki `APP_KEY`. Jalankan `php artisan key:generate --force` dan jangan gunakan kunci produksi pada repositori publik. Karena `.env` tidak disertakan dalam Git, perintah ini wajib dijalankan pada setiap clone/laptop baru.
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Akses website di `http://127.0.0.1:8000` dan panel admin di `http://127.0.0.1:8000/login`.

## Akun Admin Awal (Seeder)
- **Email:** `admin@irakicbakery.com`
- **Password:** `IrakicAdmin2026!`

> Segera ubah password atau buat akun admin resmi sebelum digunakan secara produksi.

## Pengujian Otomatis (Black Box Testing)

Menjalankan seluruh pengujian fitur:
```bash
php artisan test
```
Pengujian menggunakan database terpisah `irakic_bakery_test` (dikonfigurasi pada `phpunit.xml`).
