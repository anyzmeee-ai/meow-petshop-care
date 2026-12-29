# MEOW Pet Shop n Care

Aplikasi web e-commerce dan manajemen layanan petshop terintegrasi untuk **MEOW Pet Shop n Care** (Purwokerto, Jawa Tengah). Platform ini melayani penjualan produk hewan peliharaan, reservasi layanan (*grooming*, dokter hewan, dan penitipan *pet hotel*), portal pelanggan, serta panel operasional untuk admin dan staf.

---

## Fitur Utama

### 1. Halaman Publik & Belanja
- **Beranda, Tentang Kami & Lokasi:** Slider banner dinamis, profil toko, daftar tim dokter hewan & jadwal praktik, peta lokasi Google Maps yang responsif, serta footer dengan akordeon di tampilan mobile — seluruhnya dapat dikelola dari panel admin.
- **Katalog Produk (`/shop` & `/catalog`):**
  - Filter berdasarkan jenis hewan (`Semua`, `Kucing`, `Anjing`), kategori, merek, rentang harga, dan pencarian cepat.
  - Pengurutan (`Terpopuler`, `Terbaru`, `Harga Terendah`, `Harga Tertinggi`), *active filter chips*, pagination bernomor dengan *query string*, dan *slide-over drawer* di layar mobile.
  - Label **Rekomendasi Dokter** untuk produk klinis serta penanganan status **Stok Habis**.
- **Keranjang Belanja (`/cart`):**
  - Tambah/ubah jumlah item berbasis AJAX dengan notifikasi *toast* dan badge jumlah item dinamis di navbar.
  - **Pilih/checklist produk** yang ingin di-checkout sehingga subtotal dan proses checkout hanya menghitung item terpilih.
- **Checkout & Pembayaran (`/checkout`):**
  - Pilihan **Kurir Antar Toko** (tarif flat lokal & pemilih titik lokasi peta **Leaflet.js + OpenStreetMap** dengan *auto-fill* alamat yang menghasilkan tautan Google Maps) atau **Ambil di Toko** (gratis).
  - Metode pembayaran **QRIS Toko**, **Transfer Bank Manual**, dan **COD / Bayar di Kasir** lengkap dengan halaman invoice dan unggah bukti pembayaran.
  - Pop-up konfirmasi sebelum membuat pesanan, peringatan saat hendak meninggalkan halaman checkout, serta pemrosesan stok dengan `DB::transaction()` dan `lockForUpdate()` untuk mencegah *overselling*.
- **Reservasi Layanan (`/booking`):**
  - Pilihan **Grooming Salon**, **Dokter Hewan**, **Boarding (Pet Hotel)**, dan **Paket Kombo** dengan perhitungan biaya otomatis (termasuk jumlah malam menginap).
  - Pemilih slot jam operasional (`09:00` – `18:30 WIB`) yang otomatis memblokir slot terlewat untuk hari ini, mengecek bentrok slot di server, serta menghitung ketersediaan **kandang penitipan** (`VIP` & `Standard`).
  - Fitur **auto-save draf formulir** di browser agar isian tidak hilang saat berpindah halaman, lengkap dengan konfirmasi sebelum pengiriman.
  - Opsi **Antar-Jemput Anabul** dengan pencarian alamat, pin peta interaktif Leaflet.js, dan *auto-fill* alamat.
- **Blog Edukasi (`/blog`):** Artikel tips nutrisi, kesehatan, dan perawatan anabul.
- **Autentikasi (`/login` & `/register`):** Login, registrasi akun baru, masuk/daftar menggunakan **Google OAuth** (`laravel/socialite`), serta maskot kucing MEOW interaktif (mata mengikuti kursor di desktop & menutup mata saat kata sandi ditampilkan).

### 2. Portal Pelanggan (`/account/orders`)
- **Navigasi & Profil Akun:** Submenu ramah mobile (Profil, Keamanan, Pesanan Produk, Pesanan Layanan, Wishlist), ubah biodata, foto profil (maks. 2 MB), dan kata sandi (min. 8 karakter).
- **Pesanan Produk Saya:** Daftar pesanan ringkas yang dapat diklik untuk membuka detail & lacak status menyamping (indikator hijau saat selesai), filter tab status, rincian ongkir/kode unik, unggah bukti bayar, konfirmasi **Pesanan Diterima**, dan tombol **Beli Lagi**.
- **Pesanan Layanan Saya:** Daftar reservasi ringkas dengan detail jadwal & jam sesi (`session_slot_label`), modal detail bukti reservasi, tautan Google Maps penjemputan, dan pintasan WhatsApp **Hubungi CS**.

### 3. Panel Admin & Operasional (`/admin`)
- **Dashboard Utama:** 4 kartu metrik ringkas, **okupansi kandang penitipan dinamis**, peringatan produk butuh restock, dokter hewan jaga, **grafik pendapatan 7 hari terakhir** dengan sumbu Y terpisah & tooltip rincian produk/layanan, serta daftar aktivitas terbaru (metrik omzet disembunyikan untuk role `staff`).
- **Transaksi Produk (`/admin/orders`) & Transaksi Layanan (`/admin/bookings`):**
  - Struktur tabel seragam (`ID & Waktu`, `Pelanggan`, `Rincian Pesanan`, `Antar / Ambil`, `Total & Bayar`, `Status`, `Detail & Aksi`) dengan tampilan status bersih tanpa pill berlebih.
  - Komponen **pemilih tanggal/rentang tunggal** (*date-range picker*) yang mendukung pilih 1 tanggal atau rentang tanggal + preset cepat, filter lengkap (status, status bayar, pengiriman/layanan, metode, sesi, urutan, baris per halaman), serta pintasan **Maps ↗** & WhatsApp pelanggan.
  - Menampilkan jam sesi spesifik layanan (dengan fallback rentang jam operasional untuk reservasi manual), waktu pembuatan reservasi di modal **Kelola Status**, penugasan **kandang penitipan** spesifik dengan deteksi bentrok/perawatan, verifikasi/tolak bukti bayar, serta **Tambah Pesanan / Reservasi Manual** (*walk-in*/WA) khusus `admin` & `superadmin`.
  - Fitur **Hapus Transaksi** (hanya untuk transaksi berstatus `cancelled` atau `pending` yang belum lunas) khusus `superadmin`.
- **Master Data:**
  - **Katalog Produk (`/admin/products`)** — CRUD produk, kategori, harga, dan stok lengkap dengan filter kategori, kondisi stok, jenis hewan, status, urutan, dan jumlah per halaman.
  - **Kelola Layanan (`/admin/services`)** — CRUD paket *grooming*, *dokter hewan*, dan *pet hotel* beserta filter kategori, status, dan urutan.
  - **Kandang Penitipan (`/admin/hotel-rooms`)** — CRUD kandang `VIP` / `Standard`, status `active` / `maintenance`, filter tipe/status/ketersediaan, dan pantauan hunian hari ini.
  - **Pelanggan & Anabul (`/admin/customers`)** — Direktori *read-only* pelanggan, kontak WA, data anabul unik dari riwayat reservasi, ringkasan aktivitas belanja/reservasi, dan modal riwayat transaksi.
- **Konten Website:**
  - **Kelola Blog (`/admin/blogs`)** — CRUD artikel edukasi, filter kategori/status/urutan, dan toggle status terbit/draf.
  - **Kelola Halaman (`/admin/website-content`)** — Edit banner Beranda, konten Tentang Kami (termasuk tambah/hapus daftar **Tim Dokter Hewan**), dan halaman Lokasi (termasuk konversi otomatis tautan Google Maps ke embed).
- **Laporan Keuangan (`/admin/reports`):**
  - 6 tab laporan: **Ringkasan**, **Harian**, **Mingguan**, **Bulanan**, **Per Produk**, dan **Per Layanan**.
  - Dilengkapi grafik perbandingan periode & proporsi sumber/metode pembayaran, filter rentang tanggal/sumber/pembayaran, **Ekspor CSV** (UTF-8 BOM sesuai tab aktif), serta **Cetak / Ekspor PDF** yang mendukung layout A4 *Portrait* & *Landscape*.
- **Pengaturan & Sistem:**
  - **Kelola Akun (`/admin/users`)** — CRUD akun dan hak akses (khusus `superadmin`).
  - **Pengaturan (`/admin/settings`)** — Tab **Akun Saya** untuk semua staf internal, serta tab dinamis **Profil & Toko**, **Pembayaran**, dan **Pengiriman & Layanan** berbasis database (khusus `superadmin`).
  - **Modal Konfirmasi Global, Notifikasi Lonceng & Mode Gelap:** Semua konfirmasi dan peringatan aksi admin memakai modal kustom terpadu (menggantikan dialog bawaan browser), badge notifikasi operasional dinamis di topbar, dan toggle tema terang/gelap tersimpan di `localStorage`.

---

## Hak Akses & Peran Pengguna

| Fitur / Modul | Super Admin (`superadmin`) | Admin (`admin`) | Staff (`staff`) | Pelanggan (`pelanggan`) |
|---|:---:|:---:|:---:|:---:|
| Katalog, Keranjang, Checkout, Reservasi & Portal Pelanggan | Ya | Ya | Ya | Ya |
| Dashboard Utama (`/admin`) | Penuh | Penuh | Operasional saja (tanpa omzet) | Ditolak |
| Lihat & Update Status Transaksi Produk | Ya | Ya | Ya | Ditolak |
| Tambah Pesanan Manual & Verifikasi Bayar Produk | Ya | Ya | Ditolak (`403`) | Ditolak |
| Lihat, Kelola Status & Verifikasi Bayar Layanan | Ya | Ya | Ya | Ditolak |
| Tambah Reservasi Manual | Ya | Ya | Ditolak (`403`) | Ditolak |
| Hapus Transaksi (`cancelled` atau `pending` + `unpaid`) | Ya | Ditolak (`403`) | Ditolak (`403`) | Ditolak |
| Master Data (`Produk`, `Layanan`, `Kandang Penitipan`, `Pelanggan & Anabul`) | Ya | Ya | Ditolak (`403`) | Ditolak |
| Konten Website (`Kelola Blog`, `Kelola Halaman`) | Ya | Ya | Ditolak (`403`) | Ditolak |
| Laporan Keuangan & Ekspor CSV (`/admin/reports`) | Ya | Ya | Ditolak (`403`) | Ditolak |
| Pengaturan Akun Saya (`/admin/settings`) | Ya | Ya | Ya | Ditolak |
| Pengaturan Toko Dinamis (`/admin/settings/store/*`) | Ya | Ditolak (`403`) | Ditolak (`403`) | Ditolak |
| Kelola Akun Pengguna (`/admin/users`) | Ya | Ditolak (`403`) | Ditolak (`403`) | Ditolak |

---

## Teknologi yang Digunakan

- **Backend:** PHP `^8.3`, Laravel `^13.17`, Laravel Socialite `^5.31` (Google OAuth)
- **Frontend:** Blade Templates, Tailwind CSS `^4.0.0`, Vite `^8.0.0`, Lucide Icons (`^1.59.0`), Leaflet.js + OpenStreetMap / Nominatim (via CDN)
- **Database:** SQLite (default di `.env.example`) atau MySQL (mis. MySQL 8.x di Laragon)
- **Quality & Testing:** PHPUnit `^12.5.12`, Laravel Pint `^1.27`
- **Konfigurasi Lokal:** Timezone `Asia/Jakarta` (WIB) & locale `id`

---

## Struktur Singkat Proyek

```text
app/
├── Http/Controllers/
│   ├── Admin/                 # Panel admin (Order, Booking, Product, ServicePackage,
│   │                          # HotelRoom, Customer, Blog, WebsiteContent, Report, User, Profile)
│   ├── Auth/                  # GoogleAuthController
│   ├── BookingPaymentController.php
│   ├── CustomerPortalController.php
│   ├── OrderCheckoutController.php
│   ├── OrderPaymentController.php
│   └── ShopController.php
├── Models/                    # Booking, Category, HotelRoom, Order, OrderItem,
│                              # Post, Product, ServicePackage, Setting, User
└── Support/
    ├── helpers.php            # Helper store_setting() dengan fallback config/store.php
    └── WebsiteContent.php     # Helper konten dinamis Beranda, Tentang, Lokasi & embed Maps
config/
└── store.php                  # Fallback konfigurasi toko (single source of truth)
database/
├── migrations/                # Skema tabel lengkap termasuk settings & hotel_rooms
└── seeders/DatabaseSeeder.php # Data awal pengguna, 5 kategori, 18 produk, 10 paket layanan,
                               # 10 kandang penitipan, 4 artikel blog & contoh transaksi
resources/views/
├── components/admin/          # Komponen reusable admin (date-range-picker)
├── layouts/                   # Layout publik & admin (sidebar, topbar, dark mode, modal dialog global)
└── pages/                     # public/ (termasuk account/, bookings/, orders/), auth/ (+ _mascot), admin/
routes/web.php                 # Seluruh definisi route publik, auth, pelanggan & admin
```

---

## Instalasi & Menjalankan Secara Lokal

### Prasyarat
- PHP 8.3+ beserta ekstensi standar Laravel (`pdo`, `mbstring`, `openssl`, `fileinfo`, `curl`, dll.)
- Composer
- Node.js & npm
- Database SQLite atau MySQL (mis. Laragon)

### Langkah Setup

1. **Salin file environment & pasang dependensi:**
   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```

2. **Konfigurasi database di `.env`:**
   - Default di `.env.example` menggunakan SQLite (`DB_CONNECTION=sqlite`).
   - Jika memakai MySQL (contoh di Laragon), sesuaikan:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=meow_petshop
     DB_USERNAME=root
     DB_PASSWORD=
     ```

3. **Jalankan migrasi, seeder, symlink storage, dan build aset:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```

4. **Jalankan server development:**
   - Opsi satu perintah (Laravel dev):
     ```bash
     composer run dev
     ```
   - Atau jalankan di dua terminal terpisah:
     ```bash
     php artisan serve
     npm run dev
     ```
   Akses aplikasi di `http://localhost:8000` (atau sesuai `APP_URL` di `.env`).

### Variabel `.env` Penting
- **Kontak & Informasi Toko (`config/store.php`):** `STORE_NAME`, `STORE_ADDRESS`, `STORE_ADDRESS_FULL`, `STORE_PHONE_DISPLAY`, `STORE_WHATSAPP_NUMBER`, `STORE_EMAIL`, `STORE_OPEN_HOURS`, `STORE_OPEN_HOURS_TIME`, `STORE_MAPS_URL`, `STORE_LEAD_VET_NAME`, `STORE_LEAD_VET_INITIALS`, `STORE_LEAD_VET_HOURS`. Nilai ini menjadi fallback jika pengaturan toko dinamis di database belum diubah oleh `superadmin`.
- **Google OAuth (opsional):** `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`.
- **Password Awal Seeder:** `SEED_SUPERADMIN_PASSWORD`, `SEED_ADMIN_PASSWORD`, `SEED_STAFF_PASSWORD`, `SEED_CUSTOMER_PASSWORD`.

---

## Akun Seed

Seeder tidak menyimpan password secara *hardcode* di kode sumber. Di environment **lokal/testing**, jika variabel `SEED_*_PASSWORD` dikosongkan, `DatabaseSeeder` akan membuat password acak 24 karakter dan menampilkannya **sekali** di output terminal. Di **produksi**, variabel tersebut wajib diisi sebelum seeding.

| Role | Email | Username | Variabel Password |
|---|---|---|---|
| `superadmin` | `superadmin@meowpetshop.com` | `superadmin` | `SEED_SUPERADMIN_PASSWORD` |
| `admin` | `admin@meowpetshop.com` | `admin` | `SEED_ADMIN_PASSWORD` |
| `staff` | `staff@meowpetshop.com` | `staff` | `SEED_STAFF_PASSWORD` |
| `pelanggan` | `pelanggan@meowpetshop.com` | `pelanggan` | `SEED_CUSTOMER_PASSWORD` |
| `pelanggan` | `budi@gmail.com` | `budisantoso` | `SEED_CUSTOMER_PASSWORD` |

---

## Pengujian & Pemformatan Kode

```bash
# Menjalankan seluruh test suite PHPUnit
php artisan test --compact

# Merapikan gaya kode PHP sesuai standar Laravel Pint
vendor/bin/pint --format agent

# Membangun ulang aset frontend setelah mengubah CSS/JS/Blade
npm run build
```

---

## Dokumentasi Tambahan

- [Product Requirements Document (`docs/prd.md`)](docs/prd.md)
- [Dokumen Desain (`docs/design.md`)](docs/design.md)

## Lisensi

Proyek ini dikembangkan di atas framework Laravel yang berlisensi [MIT License](https://opensource.org/licenses/MIT).
