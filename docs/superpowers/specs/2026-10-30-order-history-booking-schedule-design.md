# Design Document: Riwayat & Status Pesanan serta Jadwal Booking Layanan

**Tanggal:** 30 Oktober 2026  
**Status:** Menunggu Persetujuan (Pending Approval)  
**Aplikasi:** MEOW Pet Shop & Care (Laravel 11 / PHP 8.3)

---

## 1. Intent & Latar Belakang (The Why)
Saat ini sistem MEOW Pet Shop memiliki:
1. Panel admin yang sudah mendukung pengelolaan status pesanan barang (`orders`) dan reservasi layanan (`bookings`).
2. Di sisi publik/pelanggan, fitur keranjang belanja sebelumnya masih bertumpu pada tombol pesan langsung ke WhatsApp tanpa pencatatan transaksi pesanan resmi ke database.
3. Menu dropdown profil pelanggan menampilkan pintasan **"Riwayat & Status Pesanan"** dan **"Jadwal Booking & Layanan"**, namun tautan tersebut masih mengarah ke halaman katalog umum dan formulir booking awal sebagai penampung sementara.

Tujuan dari fitur ini adalah menyediakan **alur checkout pesanan barang berbasis web** yang terhubung langsung ke database dan panel admin, serta menyediakan **halaman Customer Portal terpadu** di mana pelanggan dapat memantau riwayat & perkembangan status pesanan produk maupun jadwal janji temu layanan anabul mereka secara *real-time*.

---

## 2. Goals, Non-Goals, & Anti-Goals

### Goals
- **Penyimpanan Transaksi Pesanan:** Checkout produk melalui website yang mencatat transaksi ke tabel `orders` dan `order_items`, memotong stok produk secara aman via database transaction, dan menghubungkannya dengan akun pelanggan (`user_id`).
- **Penyimpanan Reservasi Layanan:** Booking layanan otomatis menautkan `user_id` pelanggan yang sedang login.
- **Customer Portal Terpadu (`/account/orders`):** Satu halaman beranda akun dengan navigasi tab cepat:
  - Tab 1: **📦 Pesanan Produk:** Daftar pesanan, filter status (Semua, Menunggu Pembayaran, Diproses, Dikirim, Selesai, Dibatalkan), rincian produk, ringkasan biaya, alamat pengiriman, dan tombol konfirmasi WhatsApp.
  - Tab 2: **📅 Jadwal Layanan:** Kartu reservasi perawatan anabul (Grooming, Pet Hotel, Vet Clinic), informasi sesi waktu (Pagi/Siang/Sore), tanggal janji temu, data hewan, dan indikator progres status pengerjaan (Menunggu Konfirmasi ➔ Dikonfirmasi ➔ Dijemput ➔ Sedang Dilayani ➔ Diantar Pulang ➔ Selesai).
- **Integrasi Menu Profil:** Mengarahkan menu **"Riwayat & Status Pesanan"** dan **"Jadwal Booking & Layanan"** di header navigasi langsung ke tab portal yang bersangkutan.
- **Sinkronisasi Admin:** Setiap perubahan status yang dilakukan admin di `/admin/orders` dan `/admin/bookings` langsung tercermin pada halaman pelanggan.

### Non-Goals
- Tidak mengintegrasikan *payment gateway* pihak ketiga otomatis (seperti Midtrans/Xendit) untuk saat ini. Pembayaran menggunakan metode Transfer Bank manual, QRIS statis, dan Bayar di Tempat (COD / Saat Ambil).
- Tidak mengubah antarmuka panel admin yang sudah berfungsi dengan baik, melainkan memastikan data dari pelanggan masuk dengan format yang sesuai dengan ekspektasi controller admin.

### Anti-Goals
- Jangan sampai keranjang belanjaan lokal hilang sebelum order benar-benar sukses tersimpan di database.
- Jangan sampai stok produk berkurang jika proses simpan pesanan gagal (gunakan `DB::transaction`).
- Jangan biarkan pesanan antar pengguna bercampur (batasi kueri pesanan hanya milik user yang sedang terotentikasi).

---

## 3. Rencana Arsitektur & Perubahan Database

### 3.1 Migrasi Skema Database
Menambahkan kolom `user_id` pada tabel `orders` dan `bookings`:
- `orders.user_id`: `foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()` (ditempatkan setelah `order_code`).
- `orders.payment_method`: `enum('payment_method', ['transfer', 'qris', 'cod'])->default('transfer')`.
- `bookings.user_id`: `foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()` (ditempatkan setelah `booking_code`).

### 3.2 Relasi Model Eloquent
- **`App\Models\User`**:
  - `orders()`: `hasMany(Order::class)`
  - `bookings()`: `hasMany(Booking::class)`
- **`App\Models\Order`**:
  - `user()`: `belongsTo(User::class)`
- **`App\Models\Booking`**:
  - `user()`: `belongsTo(User::class)`

---

## 4. Alur Pengguna (User Flows)

### 4.1 Alur Checkout Barang
1. Pelanggan membuka *Cart Drawer* di website, melihat barang belanjaan, lalu menekan tombol **"Lanjut ke Checkout"**.
2. Jika belum login, sistem mengarahkan ke halaman login dan kembali ke checkout setelah sukses masuk.
3. Di halaman `/checkout`, pelanggan melihat:
   - Ringkasan item belanja, subtotal, dan total bayar.
   - Pilihan metode pengiriman: *Kurir Toko (Delivery)* (tambah ongkir Rp 15.000) atau *Ambil di Toko (Pickup)* (ongkir Rp 0).
   - Form nama penerima, nomor WhatsApp, dan alamat pengiriman (otomatis terisi dari profil user).
   - Pilihan metode pembayaran: Transfer Bank (BCA/Mandiri), QRIS, atau COD.
4. Pelanggan menekan **"Konfirmasi & Buat Pesanan"**:
   - Backend memvalidasi ketersediaan stok produk.
   - Dibuat kode unik pesanan (misal: `ORD-YYMMDDXXXX`).
   - Disimpan dalam `DB::transaction()`: catat `Order`, catat setiap `OrderItem`, kurangi `Product.stock`.
   - Cart di localStorage dibersihkan.
   - Redirect ke halaman portal pesanan dengan pesan status sukses dan rincian instruksi pembayaran.
5. Admin menerima pesanan di panel `/admin/orders` dan dapat memperbarui statusnya.

### 4.2 Alur Booking Layanan
1. Pelanggan mengisi formulir reservasi di `/booking` (pilih paket layanan, nama anabul, tanggal, sesi waktu, metode antar-jemput).
2. Ketika disubmit (POST `/booking`), backend otomatis mengisi `user_id = Auth::id()`.
3. Setelah reservasi tercatat di database, pelanggan langsung diarahkan ke halaman jadwal booking mereka (`/account/orders?tab=bookings`) dengan notifikasi status `pending` (Menunggu Konfirmasi).
4. Admin menerima data reservasi di `/admin/bookings` dan memperbarui status pengerjaan (misal: anabul dijemput ➔ sedang grooming ➔ selesai).

### 4.3 Alur Pemantauan Status di Customer Portal (`/account/orders`)
1. Pelanggan membuka dropdown akun di navbar, mengklik **"Riwayat & Status Pesanan"** atau **"Jadwal Booking & Layanan"**.
2. Halaman menampilkan kartu-kartu pesanan dan booking dengan desain estetik yang selaras dengan tema MEOW Pet Shop:
   - **Tab Pesanan:** Pelanggan dapat memfilter berdasarkan status (*Semua, Menunggu Pembayaran, Diproses, Dikirim, Selesai*). Terdapat tombol salin kode pesanan, rincian produk, total bayar, alamat pengiriman, dan tombol konfirmasi ke CS WhatsApp toko bila perlu bantuan.
   - **Tab Layanan:** Menampilkan *timeline/stepper* progres pengerjaan anabul (*Pending ➔ Confirmed ➔ Picked Up ➔ In Progress ➔ Delivering ➔ Completed*), informasi tanggal & jam sesi, dan jenis paket perawatan.

---

## 5. Rincian Rute (Routes)
- `GET /checkout` ➔ `OrderCheckoutController@index` (Middleware: `auth`)
- `POST /checkout` ➔ `OrderCheckoutController@store` (Middleware: `auth`)
- `GET /account/orders` ➔ `CustomerPortalController@index` (Middleware: `auth`, name: `account.orders`)
- `GET /orders` ➔ Redirect ke `account.orders`
- `GET /account/orders/{order:order_code}` ➔ `CustomerPortalController@showOrder` (name: `account.orders.show`)
- Update `POST /booking` untuk menyimpan `user_id: Auth::id()` bila sedang login.

---

## 6. Keputusan Builder (Builder's Calls)
1. **Nomor Rekening Toko:** Disajikan di halaman detail pesanan berstatus *pending* (BCA & Mandiri) beserta petunjuk transfer dan tombol cepat "Kirim Bukti Pembayaran via WhatsApp".
2. **Fallback Nomor Telepon:** Jika akun user dibuat sebelum penambahan relasi, pencarian pesanan juga mencocokkan nomor telepon pelanggan agar data lama tetap dapat ditautkan jika nomornya identik.
3. **Format Kode Transaksi:** Mengikuti standar yang sudah ada di seeder: `ORD-XXXXXX` untuk pesanan barang, dan `BK-XXXXXX` untuk reservasi layanan.

---

## 7. Verifikasi & Pengujian
- Unit / Feature test untuk `CheckoutTest`:
  - Pelanggan yang login berhasil checkout barang dan stok berkurang.
  - Keranjang kosong ditolak saat checkout.
  - Data pesanan muncul di query `admin/orders` dan portal `account/orders`.
- Feature test untuk `CustomerPortalTest`:
  - User hanya bisa melihat pesanan & booking miliknya sendiri.
  - Tab pesanan dan tab booking memuat data dengan benar sesuai statusnya.
  - Pembaruan status oleh admin langsung tampil di halaman pelanggan.
