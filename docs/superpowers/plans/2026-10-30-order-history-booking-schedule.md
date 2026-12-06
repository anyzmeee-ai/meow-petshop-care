# Riwayat & Status Pesanan serta Jadwal Booking Layanan Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membangun alur checkout transaksi barang di web, menghubungkan pesanan dan booking ke akun pelanggan, serta menyediakan halaman Customer Portal terpadu untuk memantau status pesanan dan jadwal layanan.

**Architecture:** Menambahkan relasi `user_id` pada tabel `orders` dan `bookings`. Mengembangkan controller dan halaman checkout web dengan `DB::transaction` untuk memotong stok dan mencatat pesanan, serta `CustomerPortalController` untuk menampilkan pesanan produk dan jadwal booking dalam satu portal bertab.

**Tech Stack:** Laravel 11, PHP 8.3, Blade, Tailwind CSS, Lucide Icons, SQLite/MySQL, PHPUnit.

**Spec:** `docs/superpowers/specs/2026-10-30-order-history-booking-schedule-design.md`

## Global Constraints
- Laravel 11 / PHP 8.3 dengan type hinting dan return types eksplisit pada semua method controller.
- Mengikuti styling Blade dan Tailwind CSS toko MEOW Pet Shop (`#ea580c`, `#1c1917`, rounded pill badges, Lucide icons).
- Pembayaran web mendukung Transfer Bank manual (BCA, Mandiri), QRIS statis, dan Bayar di Tempat (COD / Saat Ambil).
- Menjalankan `vendor/bin/pint --dirty --format agent` setelah perubahan file PHP.

## Review Focus
1. **Keranjang Kosong:** Jika user mengakses `/checkout` tanpa item di cart, tampilkan peringatan dan redirect kembali ke `/catalog`.
2. **Stok Tidak Mencukupi:** Validasi ketersediaan stok saat submit checkout; batalkan transaksi jika stok produk habis.
3. **Isolasi Akun Pelanggan:** Pelanggan hanya boleh melihat daftar pesanan dan booking milik akunnya sendiri (tidak boleh mengakses pesanan user lain).
4. **Metode Pengiriman:** Jika `delivery_method == 'delivery'`, wajib mengisi `shipping_address` dan menambahkan ongkir Rp 15.000; jika `pickup`, ongkir Rp 0.
5. **Akses Non-Login:** Mengakses `/checkout` atau `/account/orders` saat belum login harus mengarahkan ke halaman login dengan pengalihan balik setelah berhasil masuk.

---

### Task 1: Database Migration & Model Associations

**Files:**
- Create: `database/migrations/2026_10_30_000001_add_user_id_and_payment_method_to_orders_and_bookings.php`
- Modify: `app/Models/User.php`
- Modify: `app/Models/Order.php`
- Modify: `app/Models/Booking.php`
- Test: `tests/Feature/OrderBookingModelRelationTest.php`

**Interfaces:**
- Consumes: Skema tabel `users`, `orders`, `bookings` yang sudah ada.
- Produces: Kolom `orders.user_id`, `orders.payment_method`, `bookings.user_id`, relasi `User::orders()`, `User::bookings()`, `Order::user()`, `Booking::user()`.

- [ ] **Step 1: Write the failing test**
Create `tests/Feature/OrderBookingModelRelationTest.php`:
```php
<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Order;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderBookingModelRelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_have_orders_and_bookings(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Regular',
            'slug' => 'grooming-regular',
            'service_type' => 'grooming',
            'price' => 75000,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-TEST01',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_phone' => '081234567890',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Mawar No 1',
            'shipping_cost' => 15000,
            'total_amount' => 150000,
            'payment_method' => 'transfer',
            'status' => 'pending',
        ]);

        $booking = Booking::create([
            'booking_code' => 'BK-TEST01',
            'user_id' => $user->id,
            'service_package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_phone' => '081234567890',
            'pet_name' => 'Milo',
            'pet_type' => 'kucing',
            'pet_weight' => 4.0,
            'booking_date' => now()->toDateString(),
            'session_time' => 'pagi',
            'total_price' => 75000,
            'status' => 'pending',
        ]);

        $this->assertTrue($user->orders->contains($order));
        $this->assertTrue($user->bookings->contains($booking));
        $this->assertEquals($user->id, $order->user->id);
        $this->assertEquals($user->id, $booking->user->id);
        $this->assertEquals('transfer', $order->payment_method);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**
Run: `php artisan test --filter=OrderBookingModelRelationTest`
Expected: FAIL (unknown column user_id / payment_method).

- [ ] **Step 3: Create migration and update models**
1. Buat migration `database/migrations/2026_10_30_000001_add_user_id_and_payment_method_to_orders_and_bookings.php`:
   - Tambah `user_id` (foreignId nullable constrained to users nullOnDelete) dan `payment_method` enum (`transfer`, `qris`, `cod` default `transfer`) pada `orders`.
   - Tambah `user_id` (foreignId nullable constrained to users nullOnDelete) pada `bookings`.
2. Jalankan `php artisan migrate`.
3. Update `app/Models/User.php`: tambahkan relasi `orders(): HasMany` dan `bookings(): HasMany`.
4. Update `app/Models/Order.php`: tambahkan `user_id`, `payment_method` ke `$fillable`, dan relasi `user(): BelongsTo`.
5. Update `app/Models/Booking.php`: tambahkan `user_id` ke `$fillable`, dan relasi `user(): BelongsTo`.

- [ ] **Step 4: Run test to verify it passes**
Run: `php artisan test --filter=OrderBookingModelRelationTest`
Expected: PASS.

- [ ] **Step 5: Format code & Commit**
Run Pint and commit:
```bash
git add database/migrations app/Models tests/Feature/OrderBookingModelRelationTest.php
git commit -m "feat(database): add user_id and payment_method to orders and bookings"
```

---

### Task 2: Order Checkout Backend Logic & API (`OrderCheckoutController`)

**Files:**
- Create: `app/Http/Controllers/OrderCheckoutController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/OrderCheckoutTest.php`

**Interfaces:**
- Consumes: Model `Product`, `Order`, `OrderItem`, tabel `users`.
- Produces:
  - `GET /checkout` (named `checkout.index`) ➔ render form checkout dengan data cart.
  - `POST /checkout` (named `checkout.store`) ➔ validasi stok, catat order & items dalam DB::transaction, potong stok produk, redirect ke detail pesanan.

- [ ] **Step 1: Write the failing test**
Create `tests/Feature/OrderCheckoutTest.php`:
- Test 1: User belum login diarahkan ke login saat buka `/checkout`.
- Test 2: User yang login berhasil checkout produk: stok produk berkurang, record order dan order_item tercipta dengan status `pending`.
- Test 3: Checkout gagal jika stok produk tidak mencukupi.

- [ ] **Step 2: Run test to verify it fails**
Run: `php artisan test --filter=OrderCheckoutTest`
Expected: FAIL (route [checkout.index] not defined).

- [ ] **Step 3: Implement OrderCheckoutController & Routes**
1. Buat `app/Http/Controllers/OrderCheckoutController.php`:
   - Method `index(Request $request): View|RedirectResponse`: memeriksa login user, menampilkan form checkout.
   - Method `store(Request $request): RedirectResponse`:
     - Validasi request (`items` array, `items.*.id`, `items.*.quantity`, `customer_name`, `customer_phone`, `delivery_method` in:delivery,pickup, `shipping_address`, `payment_method` in:transfer,qris,cod, `shipping_notes`).
     - Jalankan `DB::transaction()`:
       - Cek stok setiap produk. Jika kurang dari quantity, throw validation exception.
       - Hitung shipping cost (Rp 15.000 jika delivery, Rp 0 jika pickup).
       - Buat kode pesanan unik `ORD-` + uppercase random string (contoh: `ORD-` . date('ymd') . strtoupper(Str::random(4))).
       - Simpan `Order` dengan `user_id = Auth::id()`.
       - Simpan `OrderItem` dan kurangi `Product::decrement('stock', $qty)`.
     - Return redirect ke `route('account.orders.show', $order->order_code)` dengan flash session status sukses dan trigger untuk membersihkan cart di localStorage.
2. Daftarkan rute di `routes/web.php`:
   - `Route::middleware('auth')->group(function () { Route::get('/checkout', [OrderCheckoutController::class, 'index'])->name('checkout.index'); Route::post('/checkout', [OrderCheckoutController::class, 'store'])->name('checkout.store'); });`

- [ ] **Step 4: Run test to verify it passes**
Run: `php artisan test --filter=OrderCheckoutTest`
Expected: PASS.

- [ ] **Step 5: Format code & Commit**
```bash
git add app/Http/Controllers/OrderCheckoutController.php routes/web.php tests/Feature/OrderCheckoutTest.php
git commit -m "feat(checkout): implement order checkout backend logic and stock deduction"
```

---

### Task 3: Checkout View UI & Cart Drawer Integration

**Files:**
- Create: `resources/views/pages/public/checkout.blade.php`
- Modify: `resources/views/layouts/public.blade.php`
- Test: `tests/Feature/CheckoutViewTest.php`

**Interfaces:**
- Consumes: Route `checkout.index`, `checkout.store`, data cart dari `localStorage.getItem('meow_cart')`.
- Produces: Antarmuka checkout lengkap dan pembaruan tombol di keranjang belanja.

- [ ] **Step 1: Write the failing test**
Create `tests/Feature/CheckoutViewTest.php`:
- Verify `/checkout` returns status 200 for authenticated user.
- Verify presence of delivery method options, payment method radio buttons, and order form elements.

- [ ] **Step 2: Run test to verify it fails**
Run: `php artisan test --filter=CheckoutViewTest`
Expected: FAIL (view not found).

- [ ] **Step 3: Implement checkout.blade.php & update public.blade.php**
1. Buat `resources/views/pages/public/checkout.blade.php`:
   - Layout `@extends('layouts.public')`.
   - Bagian kiri: Formulir Data Penerima (Nama, No WhatsApp, Alamat Pengiriman, Opsi Kurir Antar / Ambil Sendiri) dan Pilihan Metode Pembayaran (Transfer Bank BCA & Mandiri, QRIS, Bayar di Tempat/COD).
   - Bagian kanan: Ringkasan Keranjang Belanja (membaca data `meow_cart` dari browser, mengisi input hidden JSON saat submit, menampilkan subtotal, ongkir, dan total bayar).
   - Validasi client-side: jika cart kosong di localStorage, tampilkan empty state dengan link kembali ke `/catalog`.
2. Update `resources/views/layouts/public.blade.php`:
   - Ganti tombol footer cart drawer dari sekadar `checkout via whatsapp` menjadi:
     `<a href="{{ route('checkout.index') }}" class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#ea580c] hover:bg-[#c2410c] text-white font-bold text-sm shadow-md transition-all"><span>Lanjut ke Checkout</span><i data-lucide="arrow-right" class="w-4 h-4"></i></a>`.
   - Tetap sediakan tombol sekunder kecil "Bantuan Chat WhatsApp" bila pelanggan ingin bertanya terlebih dahulu.

- [ ] **Step 4: Run test to verify it passes**
Run: `php artisan test --filter=CheckoutViewTest`
Expected: PASS.

- [ ] **Step 5: Format code & Commit**
```bash
git add resources/views/pages/public/checkout.blade.php resources/views/layouts/public.blade.php tests/Feature/CheckoutViewTest.php
git commit -m "feat(ui): add checkout page and connect cart drawer checkout button"
```

---

### Task 4: Booking Service Linking to Authenticated User

**Files:**
- Modify: `routes/web.php` (rute `POST /booking`)
- Test: `tests/Feature/BookingCustomerSyncTest.php`

**Interfaces:**
- Consumes: `POST /booking` payload.
- Produces: Record `Booking` dengan `user_id` terisi jika user login, dan redirect ke tab jadwal layanan pelanggan.

- [ ] **Step 1: Write the failing test**
Create `tests/Feature/BookingCustomerSyncTest.php`:
- Test: Ketika user login submit reservasi di `/booking`, record `Booking` tersimpan dengan `user_id = auth()->id()` dan diarahkan ke `route('account.orders', ['tab' => 'bookings'])` dengan pesan sukses.

- [ ] **Step 2: Run test to verify it fails**
Run: `php artisan test --filter=BookingCustomerSyncTest`
Expected: FAIL.

- [ ] **Step 3: Update POST /booking in routes/web.php**
1. Tambahkan `'user_id' => Auth::id()` pada data `Booking::create(...)`.
2. Jika request bukan JSON/AJAX, ubah return redirect dari `back()` menjadi:
   `return redirect()->route('account.orders', ['tab' => 'bookings'])->with('status', 'Reservasi #' . $bookingCode . ' berhasil dibuat! Silakan pantau status booking Anda di bawah ini.');`
3. Jika request JSON, sertakan redirect URL dalam payload response.

- [ ] **Step 4: Run test to verify it passes**
Run: `php artisan test --filter=BookingCustomerSyncTest`
Expected: PASS.

- [ ] **Step 5: Format code & Commit**
```bash
git add routes/web.php tests/Feature/BookingCustomerSyncTest.php
git commit -m "feat(booking): associate booking with authenticated user and redirect to portal"
```

---

### Task 5: Customer Portal (`/account/orders`) & Navbar Links Integration

**Files:**
- Create: `app/Http/Controllers/CustomerPortalController.php`
- Create: `resources/views/pages/public/account/orders.blade.php`
- Create: `resources/views/pages/public/account/order-detail.blade.php`
- Modify: `routes/web.php`
- Modify: `resources/views/layouts/public.blade.php`
- Test: `tests/Feature/CustomerPortalTest.php`

**Interfaces:**
- Consumes: Relasi user `orders` dan `bookings`.
- Produces:
  - `GET /account/orders`: portal akun pelanggan dengan Tab 1 (Pesanan Produk) & Tab 2 (Jadwal Layanan).
  - `GET /account/orders/{order:order_code}`: halaman rincian invoice & instruksi pembayaran.
  - Navbar links: `Riwayat & Status Pesanan` ➔ `route('account.orders', ['tab' => 'orders'])`, `Jadwal Booking & Layanan` ➔ `route('account.orders', ['tab' => 'bookings'])`.

- [ ] **Step 1: Write the failing test**
Create `tests/Feature/CustomerPortalTest.php`:
- Test 1: User belum login diarahkan ke login saat mengakses `/account/orders`.
- Test 2: User hanya melihat pesanan dan booking miliknya sendiri.
- Test 3: Tab pesanan menampilkan daftar order dengan badge status yang sesuai.
- Test 4: Tab booking menampilkan kartu booking dengan tanggal, sesi waktu, dan anabul.
- Test 5: Halaman detail invoice order menampilkan rincian barang, total bayar, dan instruksi rekening jika pending.

- [ ] **Step 2: Run test to verify it fails**
Run: `php artisan test --filter=CustomerPortalTest`
Expected: FAIL.

- [ ] **Step 3: Implement CustomerPortalController & Views**
1. Buat `app/Http/Controllers/CustomerPortalController.php`:
   - Method `index(Request $request)`:
     - Ambil user login `$user = Auth::user()`.
     - Ambil pesanan: `Order::with('items.product')->where(function($q) use ($user) { $q->where('user_id', $user->id); if ($user->phone) { $q->orWhere('customer_phone', $user->phone); } })->latest()->get()`.
     - Ambil bookings: `Booking::with('servicePackage')->where(function($q) use ($user) { $q->where('user_id', $user->id); if ($user->phone) { $q->orWhere('customer_phone', $user->phone); } })->latest()->get()`.
     - Ambil query parameter `tab` (default: `'orders'`).
     - Return view `pages.public.account.orders`.
   - Method `showOrder(Order $order)`:
     - Validasi hak akses: `$order->user_id === Auth::id() || $order->customer_phone === Auth::user()->phone` (jika tidak cocok, abort 403).
     - Load `items.product`.
     - Return view `pages.public.account.order-detail`.
2. Buat `resources/views/pages/public/account/orders.blade.php`:
   - Desain modern, bersih, dan responsif.
   - Header profil pelanggan ringkas (Nama, Email, Jumlah Pesanan Aktif, Jadwal Layanan Mendatang).
   - Tab navigasi interaktif: **📦 Pesanan Produk** & **📅 Jadwal Layanan**.
   - Tab 1 (Pesanan Produk): Filter chip status (*Semua, Menunggu Pembayaran, Diproses, Dikirim, Selesai*), kartu pesanan dengan badge warna status yang jelas, tanggal, rincian barang yang dibeli, total harga, tombol "Lihat Rincian / Bayar", dan tombol "Hubungi CS WA".
   - Tab 2 (Jadwal Layanan): Kartu janji temu perawatan dengan nama anabul, berat badan, nama paket layanan (Grooming / Hotel / Vet), tanggal janji temu, jam sesi (Pagi / Siang / Sore), jenis metode layanan (Antar-Jemput / Walk-in), dan indikator progress bar tahapan pengerjaan.
3. Buat `resources/views/pages/public/account/order-detail.blade.php`:
   - Rincian invoice lengkap, daftar produk, ongkir, subtotal, total harga.
   - Kartu instruksi pembayaran untuk metode transfer bank (Nomor Rekening BCA: 829-012-3456 a.n MEOW Pet Shop, Mandiri: 144-00-9876543-2) dan tombol salin nomor rekening.
   - Tombol "Kirim Bukti Pembayaran ke WhatsApp Admin".
4. Update dropdown menu profil di `resources/views/layouts/public.blade.php`:
   - Ganti tautan `Riwayat & Status Pesanan` menjadi `href="{{ route('account.orders', ['tab' => 'orders']) }}"`.
   - Ganti tautan `Jadwal Booking & Layanan` menjadi `href="{{ route('account.orders', ['tab' => 'bookings']) }}"`.
   - Lakukan untuk menu desktop dan mobile drawer.
5. Daftarkan rute di `routes/web.php`.

- [ ] **Step 4: Run test to verify it passes**
Run: `php artisan test --filter=CustomerPortalTest`
Expected: PASS.

- [ ] **Step 5: Format code & Commit**
```bash
git add app/Http/Controllers/CustomerPortalController.php resources/views/pages/public/account routes/web.php resources/views/layouts/public.blade.php tests/Feature/CustomerPortalTest.php
git commit -m "feat(portal): implement unified customer order and booking schedule portal"
```

---

### Task 6: Admin Synchronization, End-to-End Verification & Formatting

**Files:**
- Test: `tests/Feature/AdminCustomerOrderBookingSyncTest.php`

**Interfaces:**
- Consumes: Alur penuh dari pesanan/booking pelanggan hingga update status di Admin Panel.
- Produces: Verifikasi menyeluruh dan kode terformat bersih sesuai standar Pint.

- [ ] **Step 1: Write integration test**
Create `tests/Feature/AdminCustomerOrderBookingSyncTest.php`:
- Skenario 1: Pelanggan melakukan checkout ➔ pesanan muncul di `admin.orders.index` ➔ Admin mengubah status menjadi `processing` lalu `shipping` ➔ Pelanggan membuka `/account/orders` dan melihat statusnya langsung berubah menjadi `shipping` (Dalam Pengiriman).
- Skenario 2: Pelanggan booking grooming ➔ reservasi muncul di `admin.bookings.index` ➔ Admin mengubah status menjadi `in_progress` ➔ Pelanggan melihat status reservasi berubah menjadi `in_progress` (Sedang Dilayani).

- [ ] **Step 2: Run test to verify it passes**
Run: `php artisan test --filter=AdminCustomerOrderBookingSyncTest`
Expected: PASS.

- [ ] **Step 3: Run entire test suite**
Run: `php artisan test`
Expected: All tests PASS without errors.

- [ ] **Step 4: Run Pint code style fixer**
Run: `vendor/bin/pint --dirty --format agent`
Expected: Formatting passed cleanly.

- [ ] **Step 5: Commit final changes**
```bash
git add tests/Feature/AdminCustomerOrderBookingSyncTest.php
git commit -m "test(integration): verify end-to-end admin status synchronization with customer portal"
```
