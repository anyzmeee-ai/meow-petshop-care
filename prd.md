# Product Requirements Document (PRD)
## MEOW Pet Shop & Care — Platform Website E-Commerce dan Layanan Pet Care

---

**Versi:** 1.0  
**Tanggal:** Oktober 2026  
**Status:** Draft  
**Pemilik Produk:** MEOW Pet Shop & Care, Purwokerto

---

## 1. Ringkasan Eksekutif

### 1.1 Latar Belakang

MEOW Pet Shop & Care adalah usaha pet shop yang berlokasi di Purwokerto yang menyediakan layanan lengkap untuk hewan peliharaan, mencakup penjualan produk (makanan, obat-obatan, aksesoris), layanan grooming, layanan boarding (penitipan hewan), dan konsultasi dokter hewan. Saat ini operasional bisnis masih dilakukan secara konvensional — pemesanan produk dan layanan dilakukan melalui chat WhatsApp atau kunjungan langsung ke toko.

### 1.2 Permasalahan yang Dihadapi

- **Efisiensi rendah:** Admin dan karyawan menghabiskan waktu menerima dan memproses pesanan secara manual melalui WhatsApp.
- **Keterbatasan jangkauan pelanggan:** Pelanggan tidak memiliki akses mudah untuk melihat katalog produk terkini, ketersediaan stok, dan jadwal layanan.
- **Tidak ada sistem manajemen terpusat:** Pengelolaan produk, layanan, blog, dan pesanan tersebar dan tidak terdokumentasi dengan baik.
- **Layanan jemput-antar belum terstruktur:** Layanan jemput-antar untuk grooming dan pet care tidak memiliki sistem pemesanan yang jelas.

### 1.3 Solusi

Membangun platform website e-commerce dan sistem manajemen layanan MEOW Pet Shop yang mencakup dua antarmuka utama:
1. **Portal Pelanggan (Public):** Website untuk pelanggan memesan produk dan layanan pet care secara online.
2. **Dashboard Karyawan (Admin):** Panel manajemen untuk karyawan mengelola katalog produk, pesanan, layanan, blog, dan operasional bisnis.

---

## 2. Tujuan Produk

### 2.1 Tujuan Bisnis

- Meningkatkan efisiensi operasional dengan mengurangi volume pesanan manual via WhatsApp minimal 60%.
- Memperluas jangkauan pelanggan di area Purwokerto dan sekitarnya.
- Mempermudah pelanggan dalam memesan layanan jemput-antar grooming dan pet care.
- Memberikan visibilitas penuh atas stok produk, jadwal layanan, dan status pesanan.
- Meningkatkan loyalitas pelanggan melalui fitur wishlist, histori pesanan, dan konten blog.

### 2.2 Tujuan Pengguna

| Pengguna      | Tujuan Utama                                                                                                          |
|---------------|-----------------------------------------------------------------------------------------------------------------------|
| **Pelanggan** | Menemukan dan memesan produk pet shop secara online, memesan layanan grooming/boarding dengan mudah, termasuk opsi jemput-antar |
| **Karyawan**  | Mengelola katalog produk, memproses pesanan, mengatur jadwal layanan, dan mempublikasikan konten blog                 |
| **Admin**     | Memiliki akses penuh terhadap seluruh operasional, laporan, dan konfigurasi sistem                                    |

---

## 3. Pengguna & Peran

### 3.1 Segmen Pengguna

#### Pelanggan (Customer)
- Pemilik hewan peliharaan (kucing, anjing, dll.) di Purwokerto dan sekitarnya.
- Rentang usia 18–45 tahun, melek teknologi, terbiasa berbelanja online.
- Membutuhkan kemudahan pemesanan produk dan layanan pet care tanpa harus datang langsung ke toko.

#### Karyawan (Staff)
- Staf toko MEOW Pet Shop yang bertugas mengelola katalog, memproses pesanan, dan mengatur jadwal.
- Membutuhkan dashboard yang mudah digunakan untuk operasional sehari-hari.

#### Administrator
- Pemilik atau manajer MEOW Pet Shop.
- Memiliki akses penuh ke seluruh sistem, termasuk laporan penjualan, manajemen pengguna, dan konfigurasi.

### 3.2 User Persona

**Persona 1 — Dina, Pelanggan**
- Usia: 27 tahun, karyawan swasta di Purwokerto
- Memiliki 2 ekor kucing
- Rutin membeli makanan kucing dan menggunakan layanan grooming
- Masalah: Harus chat WA panjang hanya untuk pesan grooming dan minta diantar jemput
- Kebutuhan: Booking grooming online, lihat jadwal tersedia, pesan jemput-antar

**Persona 2 — Budi, Karyawan Toko**
- Usia: 24 tahun, staf toko MEOW
- Tugasnya mencakup: update stok produk, jawab pesanan, atur jadwal grooming
- Masalah: Data produk tersebar, tidak ada sistem terpusat, sering salah informasi ke pelanggan
- Kebutuhan: Dashboard simpel untuk update katalog dan kelola pesanan

---

## 4. Fitur & Persyaratan Fungsional

### 4.1 Portal Pelanggan (Public Website)

#### 4.1.1 Halaman Beranda (Homepage)
- **[P0]** Tampilkan hero section dengan branding MEOW Pet Shop, tagline, dan CTA utama.
- **[P0]** Tampilkan produk unggulan / produk terbaru.
- **[P1]** Tampilkan layanan yang tersedia (grooming, boarding, dokter hewan, dll.).
- **[P1]** Tampilkan artikel blog terbaru.
- **[P2]** Tampilkan testimoni pelanggan.
- **[P2]** Informasi kontak dan lokasi toko.

#### 4.1.2 Katalog Produk
- **[P0]** Tampilkan semua produk dengan filter berdasarkan kategori (makanan, obat, aksesoris, dll.).
- **[P0]** Setiap produk memiliki: nama, gambar, harga, stok, kategori, deskripsi.
- **[P0]** Fitur pencarian produk dengan live search.
- **[P1]** Filter dan sorting produk (harga, kategori, stok).
- **[P1]** Halaman detail produk.
- **[P2]** Rekomendasi produk terkait.

#### 4.1.3 Keranjang Belanja (Shopping Cart)
- **[P0]** Pelanggan dapat menambahkan produk ke keranjang.
- **[P0]** Pelanggan dapat mengubah jumlah atau menghapus item dari keranjang.
- **[P0]** Ringkasan total harga sebelum checkout.
- **[P1]** Keranjang persisten (tersimpan saat halaman di-refresh).

#### 4.1.4 Wishlist / Favorit
- **[P1]** Pelanggan dapat menyimpan produk ke daftar favorit (wishlist).
- **[P1]** Wishlist dapat diakses dari mana saja di halaman.
- **[P2]** Notifikasi jika produk di wishlist kembali tersedia stok.

#### 4.1.5 Pemesanan Produk (Checkout)
- **[P0]** Form checkout dengan data pengiriman (nama, alamat, kontak).
- **[P0]** Pilihan metode pengiriman (antar ke alamat / ambil sendiri ke toko).
- **[P0]** Konfirmasi pesanan melalui WhatsApp atau sistem notifikasi.
- **[P1]** Ringkasan pesanan sebelum konfirmasi.
- **[P2]** Pilihan metode pembayaran (transfer bank, COD, dll.).

#### 4.1.6 Pemesanan Layanan (Service Booking)

Layanan yang tersedia:
- **Grooming** (mandi, potong kuku, sisir bulu, dll.)
- **Boarding** (penitipan hewan)
- **Konsultasi Dokter Hewan**
- **Layanan Jemput-Antar** (untuk grooming dan pet care)

Persyaratan:
- **[P0]** Halaman daftar layanan dengan deskripsi, harga estimasi, dan durasi.
- **[P0]** Form pemesanan layanan: jenis layanan, tanggal/waktu, data hewan (nama, jenis, berat), data pemilik.
- **[P0]** Opsi layanan jemput-antar dengan input alamat penjemputan.
- **[P1]** Pemilihan slot waktu berdasarkan ketersediaan jadwal karyawan.
- **[P1]** Konfirmasi booking melalui WhatsApp atau notifikasi sistem.
- **[P2]** Tracking status layanan secara real-time.

#### 4.1.7 Autentikasi Pelanggan
- **[P0]** Registrasi dan login dengan email & password.
- **[P1]** Login dengan akun Google (OAuth).
- **[P0]** Reset password via email.
- **[P1]** Halaman profil pelanggan (data diri, histori pesanan, histori booking layanan).

#### 4.1.8 Blog / Artikel
- **[P1]** Halaman daftar artikel dengan kategori dan pencarian.
- **[P1]** Halaman detail artikel dengan konten lengkap.
- **[P2]** Artikel terkait di bawah konten utama.

#### 4.1.9 Halaman Statis
- **[P0]** Halaman Tentang Kami (About)
- **[P0]** Halaman Kontak dengan form dan peta lokasi
- **[P1]** Halaman Layanan (overview semua layanan)
- **[P2]** Halaman FAQ

---

### 4.2 Dashboard Karyawan & Admin

#### 4.2.1 Autentikasi & Otorisasi
- **[P0]** Login karyawan dan admin dengan email & password (terpisah dari akun pelanggan).
- **[P0]** Role-based access control: Admin memiliki akses penuh, Karyawan memiliki akses terbatas.
- **[P0]** Proteksi route dashboard dari akses pelanggan biasa.

#### 4.2.2 Dashboard Utama
- **[P0]** Overview ringkas: jumlah pesanan baru, pesanan pending, booking layanan hari ini.
- **[P1]** Grafik penjualan dan tren pesanan.
- **[P2]** Notifikasi pesanan dan booking yang perlu diproses.

#### 4.2.3 Manajemen Produk (Katalog)
- **[P0]** CRUD produk: tambah, lihat, edit, hapus produk.
- **[P0]** Upload gambar produk.
- **[P0]** Kelola stok produk (in stock / out of stock / jumlah).
- **[P0]** Kelola kategori produk.
- **[P1]** Bulk import produk via CSV/Excel.
- **[P1]** Riwayat perubahan stok.

#### 4.2.4 Manajemen Pesanan Produk
- **[P0]** Lihat daftar semua pesanan pelanggan beserta statusnya.
- **[P0]** Update status pesanan (pending → diproses → dikirim → selesai / dibatalkan).
- **[P0]** Detail pesanan: produk yang dipesan, alamat pengiriman, kontak pelanggan.
- **[P1]** Filter pesanan berdasarkan status dan tanggal.
- **[P1]** Export data pesanan ke CSV/Excel.

#### 4.2.5 Manajemen Layanan
- **[P0]** CRUD jenis layanan (grooming, boarding, dll.) beserta harga dan deskripsi.
- **[P0]** Lihat daftar booking layanan.
- **[P0]** Update status booking (pending → dikonfirmasi → sedang berjalan → selesai).
- **[P0]** Kelola jadwal ketersediaan layanan (slot waktu tersedia).
- **[P1]** Assign karyawan ke booking tertentu.
- **[P1]** Kelola pesanan jemput-antar (termasuk alamat dan jadwal penjemputan).

#### 4.2.6 Manajemen Blog / Artikel
- **[P0]** CRUD artikel: buat, edit, hapus, publish/unpublish.
- **[P0]** Editor teks kaya (rich text editor) untuk konten artikel.
- **[P0]** Upload gambar untuk artikel (thumbnail dan gambar dalam konten).
- **[P1]** Kelola kategori artikel.
- **[P1]** Jadwalkan publikasi artikel.

#### 4.2.7 Manajemen Pengguna (Admin Only)
- **[P1]** Lihat daftar semua akun pelanggan.
- **[P1]** Kelola akun karyawan (tambah, edit, nonaktifkan).
- **[P2]** Log aktivitas pengguna.

#### 4.2.8 Laporan & Analitik (Admin Only)
- **[P2]** Laporan penjualan produk (harian, mingguan, bulanan).
- **[P2]** Laporan booking layanan.
- **[P2]** Produk terlaris dan layanan paling diminati.
- **[P2]** Export laporan ke PDF/Excel.

---

## 5. Persyaratan Non-Fungsional

### 5.1 Performa
- Halaman utama harus termuat dalam < 3 detik pada koneksi standar (4G).
- Live search harus memberikan hasil dalam < 500ms.
- Dashboard admin harus responsif dan tidak lag saat memuat daftar produk/pesanan besar.

### 5.2 Keamanan
- Semua data sensitif (password) harus di-hash menggunakan bcrypt.
- Proteksi CSRF pada semua form.
- Validasi dan sanitasi input di sisi server.
- Akses dashboard harus memerlukan autentikasi yang valid.
- HTTPS wajib di lingkungan produksi.

### 5.3 Responsivitas & Aksesibilitas
- Website harus responsif dan dapat digunakan dengan baik di perangkat mobile, tablet, dan desktop.
- Mengikuti prinsip dasar aksesibilitas web (kontras warna, label form, navigasi keyboard).

### 5.4 Skalabilitas
- Sistem harus mampu menangani penambahan produk, layanan, dan pengguna tanpa memerlukan refactor besar.
- Struktur database harus dirancang untuk mendukung pertumbuhan data jangka panjang.

### 5.5 Kemudahan Penggunaan (Usability)
- Dashboard karyawan harus dapat dipelajari dan digunakan oleh staf non-teknis dalam waktu singkat.
- Alur pemesanan produk dan booking layanan harus sesimpel mungkin, idealnya dalam 3 langkah atau kurang.

---

## 6. Alur Pengguna Utama (User Flows)

### 6.1 Alur Pemesanan Produk (Pelanggan)

```
Beranda
  └─> Katalog Produk
        └─> Detail Produk → Tambah ke Keranjang
              └─> Lihat Keranjang → Checkout
                    └─> Isi alamat & pilih pengiriman
                          └─> Konfirmasi Pesanan
                                └─> Notifikasi via WhatsApp / Email
```

### 6.2 Alur Booking Layanan Grooming + Jemput-Antar (Pelanggan)

```
Beranda
  └─> Halaman Layanan → Pilih Grooming
        └─> Form Booking
              ├─ Isi data hewan (nama, jenis, berat)
              ├─ Pilih tanggal & waktu
              └─ Aktifkan opsi jemput-antar + isi alamat
                    └─> Konfirmasi Booking
                          └─> Notifikasi via WhatsApp
                                └─> Karyawan menjemput → Layanan selesai → Hewan diantar kembali
```

### 6.3 Alur Mengelola Produk (Karyawan)

```
Login Dashboard
  └─> Menu Produk → Tambah Produk Baru
        └─> Isi detail (nama, gambar, harga, stok, kategori)
              └─> Simpan → Produk tampil di katalog publik
```

### 6.4 Alur Memproses Pesanan (Karyawan)

```
Login Dashboard
  └─> Menu Pesanan → Lihat Pesanan Masuk
        └─> Buka Detail Pesanan → Ubah Status ke "Diproses"
              └─> Siapkan & kirim produk → Ubah Status ke "Dikirim"
                    └─> Pesanan Selesai
```

---

## 7. Batasan & Asumsi

### 7.1 Batasan (Scope Exclusions)
- Tidak ada integrasi payment gateway otomatis pada versi pertama (konfirmasi pembayaran manual / transfer + konfirmasi).
- Tidak ada aplikasi mobile native (iOS/Android) pada versi pertama — fokus pada website responsif.
- Tidak ada sistem loyalitas poin pada versi pertama.
- Layanan hanya tersedia untuk area jangkauan toko (Purwokerto dan sekitarnya) — tidak ada fitur estimasi jarak otomatis pada versi pertama.

### 7.2 Asumsi
- Pengguna pelanggan memiliki akses internet dan perangkat yang memadai.
- Karyawan memiliki laptop atau komputer untuk mengakses dashboard.
- Konfirmasi pesanan dan booking awal masih menggunakan WhatsApp sebagai fallback komunikasi.
- MEOW Pet Shop menyediakan konten awal (foto produk, deskripsi layanan, dll.) untuk dimasukkan ke sistem.

---

## 8. Prioritas Fitur (Roadmap)

### Fase 1 — MVP (Minimum Viable Product)

**Target:** Fungsionalitas inti yang langsung menyelesaikan masalah operasional utama.

| ID   | Fitur                                      | Prioritas |
|------|--------------------------------------------|-----------|
| F-01 | Katalog produk publik + pencarian          | P0        |
| F-02 | Keranjang belanja + checkout               | P0        |
| F-03 | Form booking layanan + jemput-antar        | P0        |
| F-04 | Autentikasi pelanggan (register/login)     | P0        |
| F-05 | Dashboard CRUD produk & katalog            | P0        |
| F-06 | Dashboard manajemen pesanan                | P0        |
| F-07 | Dashboard manajemen booking layanan        | P0        |
| F-08 | Halaman beranda, about, kontak             | P0        |

### Fase 2 — Peningkatan UX & Fitur Tambahan

**Target:** Meningkatkan pengalaman pelanggan dan efisiensi karyawan.

| ID   | Fitur                                          | Prioritas |
|------|------------------------------------------------|-----------|
| F-09 | Wishlist / Favorit produk                      | P1        |
| F-10 | Blog / Artikel + manajemen blog di dashboard   | P1        |
| F-11 | Histori pesanan & booking di profil pelanggan  | P1        |
| F-12 | Slot jadwal layanan & ketersediaan             | P1        |
| F-13 | Filter & sorting katalog                       | P1        |
| F-14 | Notifikasi email otomatis                      | P1        |

### Fase 3 — Fitur Lanjutan

**Target:** Optimasi, analitik, dan fitur bisnis jangka panjang.

| ID   | Fitur                                           | Prioritas |
|------|-------------------------------------------------|-----------|
| F-15 | Laporan & analitik penjualan di dashboard       | P2        |
| F-16 | Integrasi payment gateway                       | P2        |
| F-17 | Login dengan Google (OAuth)                     | P2        |
| F-18 | Manajemen pengguna & role di dashboard          | P2        |
| F-19 | Tracking status layanan real-time               | P2        |

---

## 9. Tumpukan Teknologi

| Komponen           | Teknologi                            |
|--------------------|--------------------------------------|
| Backend Framework  | Laravel 12 (PHP 8.3)                 |
| Frontend (Blade)   | Blade Templating + Tailwind CSS      |
| JavaScript         | Alpine.js / Vanilla JS + Vite        |
| Database           | MySQL / SQLite (development)         |
| Storage (Gambar)   | Laravel Storage / Local Disk         |
| Autentikasi        | Laravel Breeze / Sanctum             |
| Rich Text Editor   | TipTap / Quill.js (untuk blog)       |
| Hosting (Produksi) | Laravel Cloud / VPS                  |

---

## 10. Kriteria Keberhasilan

| Metrik                                               | Target                           |
|------------------------------------------------------|----------------------------------|
| Pelanggan dapat memesan produk secara mandiri online  | 100% flow selesai tanpa bantuan  |
| Pelanggan dapat booking layanan + jemput-antar online | 100% flow selesai tanpa bantuan  |
| Karyawan dapat mengelola katalog tanpa pelatihan teknis | Onboarding < 1 jam             |
| Penurunan volume pesanan manual via WhatsApp          | Minimal 50% dalam 3 bulan       |
| Waktu muat halaman beranda                            | < 3 detik                        |
| Uptime sistem                                         | > 99%                            |

---

## 11. Glosarium

| Istilah          | Definisi                                                                                             |
|------------------|------------------------------------------------------------------------------------------------------|
| **Grooming**     | Layanan perawatan hewan (mandi, potong kuku, sisir, dll.) yang dilakukan oleh groomer profesional    |
| **Boarding**     | Layanan penitipan hewan di fasilitas MEOW Pet Shop                                                   |
| **Jemput-Antar** | Layanan antar-jemput hewan peliharaan dari rumah pelanggan ke toko dan kembali lagi                  |
| **Dashboard**    | Antarmuka admin/karyawan untuk mengelola operasional bisnis                                           |
| **Booking**      | Proses reservasi jadwal untuk layanan pet care                                                        |
| **Katalog**      | Daftar produk yang tersedia untuk dijual di platform                                                  |
| **P0/P1/P2**     | Prioritas fitur: P0 = Wajib (MVP), P1 = Penting, P2 = Nice-to-have                                   |

---

*Dokumen ini akan diperbarui seiring perkembangan proyek. Setiap perubahan signifikan akan dicatat dengan nomor versi yang baru.*
