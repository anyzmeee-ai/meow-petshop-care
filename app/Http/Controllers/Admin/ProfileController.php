<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the admin profile & settings page.
     */
    public function index(Request $request): View
    {
        $user = Auth::user() ?? User::whereIn('role', ['admin', 'superadmin'])->first() ?? User::first();
        $isSuperAdmin = $user?->isSuperAdmin() ?? false;

        $allowedTabs = $isSuperAdmin ? ['account', 'store', 'payment', 'shipping'] : ['account'];
        $requestedTab = (string) $request->query('tab', 'account');
        $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'account';

        $defaultRoomCodes = collect(config('store.hotel_rooms', []))
            ->pluck('code')
            ->filter()
            ->implode(', ');

        $storeSettings = $isSuperAdmin ? [
            // Tab 1: Profil & Toko
            'name' => store_setting('name', config('store.name')),
            'tagline' => store_setting('tagline', 'Solusi lengkap pakan, grooming, klinik & pet hotel Purwokerto'),
            'address_full' => store_setting('address_full', config('store.address_full', 'Jl. Jatiwinangun No. 27 Purwokerto')),
            'email' => store_setting('email', config('store.email')),
            'whatsapp_number' => store_setting('whatsapp_number', config('store.whatsapp_number', '6281115488848')),
            'phone_display' => store_setting('phone_display', config('store.phone_display')),
            'maps_url' => store_setting('maps_url', config('store.maps_url')),
            'store_lat' => store_setting('store_lat', '-7.4243'),
            'store_lng' => store_setting('store_lng', '109.2391'),
            'open_hours' => store_setting('open_hours', config('store.open_hours')),
            'store_is_open' => (string) store_setting('store_is_open', '1'),
            'lead_vet_name' => store_setting('lead_vet_name', config('store.lead_vet_name', 'drh. Ratih Pangestika')),
            'lead_vet_hours' => store_setting('lead_vet_hours', config('store.lead_vet_hours', '13.00 - 20.00 WIB')),
            'hotel_rooms_list' => store_setting('hotel_rooms_list', $defaultRoomCodes),
            'low_stock_threshold' => (string) store_setting('low_stock_threshold', '5'),

            // Tab 2: Pembayaran
            'payment_qris_enabled' => (string) store_setting('payment_qris_enabled', '1'),
            'payment_bank_enabled' => (string) store_setting('payment_bank_enabled', '1'),
            'payment_cod_enabled' => (string) store_setting('payment_cod_enabled', '1'),
            'payment_qris_image' => store_setting('payment_qris_image'),
            'payment_bank_name' => store_setting('payment_bank_name', 'BCA'),
            'payment_bank_account_number' => store_setting('payment_bank_account_number', '1234567890'),
            'payment_bank_account_holder' => store_setting('payment_bank_account_holder', 'MEOW Pet Shop n Care Purwokerto'),
            'payment_unique_code_enabled' => (string) store_setting('payment_unique_code_enabled', '1'),
            'payment_proof_deadline_hours' => (string) store_setting('payment_proof_deadline_hours', '24'),

            // Tab 3: Pengiriman & Layanan
            'shipping_courier_enabled' => (string) store_setting('shipping_courier_enabled', '1'),
            'shipping_pickup_enabled' => (string) store_setting('shipping_pickup_enabled', '1'),
            'shipping_flat_fee' => (string) store_setting('shipping_flat_fee', '15000'),
            'shipping_coverage_area' => store_setting('shipping_coverage_area', 'Purwokerto Timur, Barat, Utara, Selatan, dan sekitarnya'),
            'service_pickup_enabled' => (string) store_setting('service_pickup_enabled', '1'),
            'service_pickup_area' => store_setting('service_pickup_area', 'Area Purwokerto & sekitarnya'),
            'service_pickup_fee_note' => store_setting('service_pickup_fee_note', 'Estimasi biaya antar-jemput akan dikonfirmasi admin via WhatsApp sesuai jarak dari lokasi toko.'),
            'booking_terms_text' => store_setting('booking_terms_text', 'Anabul wajib dalam kondisi sehat, bebas penyakit menular, dan sudah divaksin dasar untuk layanan penitipan.'),
        ] : [];

        return view('pages.admin.profile', compact('user', 'activeTab', 'storeSettings', 'isSuperAdmin'));
    }

    /**
     * Update account biodata and profile photo.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user() ?? User::first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id, User::reservedEmailRule($user->email)],
            'phone' => 'nullable|string|max:25',
            'bio' => 'nullable|string|max:500',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'avatar_file.image' => 'File foto profil harus berupa gambar.',
            'avatar_file.mimes' => 'Format foto profil yang didukung: JPG, PNG, WEBP.',
            'avatar_file.max' => 'Ukuran foto profil maksimal 2MB.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->bio = $validated['bio'] ?? null;

        if ($request->hasFile('avatar_file')) {
            $path = $request->file('avatar_file')->store('avatars', 'public');
            $user->avatar = 'storage/'.$path;
        }

        $user->save();

        return back()->with('status', 'Biodata profil dan informasi akun berhasil diperbarui!');
    }

    /**
     * Update account password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user() ?? User::first();

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.'])->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('status', 'Kata sandi akun berhasil diperbarui dengan aman!');
    }

    /**
     * Remove custom profile photo and revert to initials.
     */
    public function deleteAvatar(): RedirectResponse
    {
        $user = Auth::user() ?? User::first();
        $user->avatar = null;
        $user->save();

        return back()->with('status', 'Foto profil berhasil dihapus. Akun sekarang menggunakan avatar inisial.');
    }

    /**
     * Update store profile & operational settings (Super Admin only).
     */
    public function updateStoreProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'tagline' => 'nullable|string|max:200',
            'address_full' => 'required|string|max:500',
            'email' => 'required|email|max:150',
            'whatsapp_number' => 'required|string|max:30',
            'phone_display' => 'nullable|string|max:30',
            'maps_url' => 'nullable|url|max:500',
            'store_lat' => 'nullable|numeric|between:-90,90',
            'store_lng' => 'nullable|numeric|between:-180,180',
            'open_hours' => 'required|string|max:150',
            'lead_vet_name' => 'required|string|max:120',
            'lead_vet_hours' => 'required|string|max:120',
            'hotel_rooms_list' => 'required|string|max:500',
            'low_stock_threshold' => 'required|integer|min:1|max:1000',
        ], [
            'name.required' => 'Nama toko wajib diisi.',
            'address_full.required' => 'Alamat lengkap toko wajib diisi.',
            'email.required' => 'Email resmi toko wajib diisi.',
            'email.email' => 'Format email resmi toko tidak valid.',
            'whatsapp_number.required' => 'Nomor WhatsApp CS resmi wajib diisi.',
            'maps_url.url' => 'Link Google Maps harus berupa URL yang valid.',
            'open_hours.required' => 'Jam operasional toko wajib diisi.',
            'lead_vet_name.required' => 'Nama dokter hewan jaga wajib diisi.',
            'lead_vet_hours.required' => 'Jam praktik dokter hewan wajib diisi.',
            'hotel_rooms_list.required' => 'Daftar kamar hotel wajib diisi.',
            'low_stock_threshold.min' => 'Batas peringatan stok minimal 1 pcs.',
        ]);

        $waDigits = preg_replace('/\D+/', '', $validated['whatsapp_number']) ?? '';
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62'.substr($waDigits, 1);
        } elseif (str_starts_with($waDigits, '8')) {
            $waDigits = '62'.$waDigits;
        }

        $parsedRooms = Setting::parseHotelRooms($validated['hotel_rooms_list']);
        if ($parsedRooms === []) {
            return redirect()->route('admin.settings.index', ['tab' => 'store'])
                ->withErrors(['hotel_rooms_list' => 'Masukkan minimal 1 kode kamar hotel yang valid (contoh: V-01, STD-01).'])
                ->withInput();
        }

        Setting::setMany([
            'name' => $validated['name'],
            'tagline' => $validated['tagline'] ?? '',
            'address_full' => $validated['address_full'],
            'address' => $validated['address_full'],
            'email' => $validated['email'],
            'whatsapp_number' => $waDigits ?: config('store.whatsapp_number'),
            'phone_display' => ($validated['phone_display'] ?? '') !== '' ? $validated['phone_display'] : $validated['whatsapp_number'],
            'maps_url' => $validated['maps_url'] ?? '',
            'store_lat' => $validated['store_lat'] !== null && $validated['store_lat'] !== '' ? (string) $validated['store_lat'] : '',
            'store_lng' => $validated['store_lng'] !== null && $validated['store_lng'] !== '' ? (string) $validated['store_lng'] : '',
            'open_hours' => $validated['open_hours'],
            'store_is_open' => $request->boolean('store_is_open'),
            'lead_vet_name' => $validated['lead_vet_name'],
            'lead_vet_hours' => $validated['lead_vet_hours'],
            'hotel_rooms_list' => implode(', ', array_column($parsedRooms, 'code')),
            'low_stock_threshold' => (string) $validated['low_stock_threshold'],
        ], 'profile');

        return redirect()->route('admin.settings.index', ['tab' => 'store'])
            ->with('status', 'Pengaturan Profil & Toko berhasil disimpan!');
    }

    /**
     * Update payment methods & QRIS configuration (Super Admin only).
     */
    public function updateStorePayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payment_qris_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'payment_bank_name' => 'nullable|string|max:60',
            'payment_bank_account_number' => 'nullable|string|max:60',
            'payment_bank_account_holder' => 'nullable|string|max:120',
            'payment_proof_deadline_hours' => 'required|integer|min:1|max:168',
        ], [
            'payment_qris_image.image' => 'File QRIS harus berupa gambar.',
            'payment_qris_image.mimes' => 'Format gambar QRIS harus JPG, PNG, atau WEBP.',
            'payment_qris_image.max' => 'Ukuran gambar QRIS maksimal 2MB.',
            'payment_proof_deadline_hours.required' => 'Batas waktu unggah bukti bayar wajib diisi.',
            'payment_proof_deadline_hours.min' => 'Batas waktu unggah bukti bayar minimal 1 jam.',
            'payment_proof_deadline_hours.max' => 'Batas waktu unggah bukti bayar maksimal 168 jam (7 hari).',
        ]);

        $payload = [
            'payment_qris_enabled' => $request->boolean('payment_qris_enabled'),
            'payment_bank_enabled' => $request->boolean('payment_bank_enabled'),
            'payment_cod_enabled' => $request->boolean('payment_cod_enabled'),
            'payment_bank_name' => $validated['payment_bank_name'] ?? '',
            'payment_bank_account_number' => $validated['payment_bank_account_number'] ?? '',
            'payment_bank_account_holder' => $validated['payment_bank_account_holder'] ?? '',
            'payment_unique_code_enabled' => $request->boolean('payment_unique_code_enabled'),
            'payment_proof_deadline_hours' => (string) $validated['payment_proof_deadline_hours'],
        ];

        if ($request->hasFile('payment_qris_image')) {
            $path = $request->file('payment_qris_image')->store('qris', 'public');
            $payload['payment_qris_image'] = 'storage/'.$path;
        }

        Setting::setMany($payload, 'payment');

        return redirect()->route('admin.settings.index', ['tab' => 'payment'])
            ->with('status', 'Pengaturan Pembayaran berhasil disimpan!');
    }

    /**
     * Update shipping, pickup, and booking terms settings (Super Admin only).
     */
    public function updateStoreShipping(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_flat_fee' => 'required|integer|min:0|max:1000000',
            'shipping_coverage_area' => 'nullable|string|max:300',
            'service_pickup_area' => 'nullable|string|max:300',
            'service_pickup_fee_note' => 'nullable|string|max:500',
            'booking_terms_text' => 'nullable|string|max:1000',
        ], [
            'shipping_flat_fee.required' => 'Tarif flat kurir lokal wajib diisi.',
            'shipping_flat_fee.min' => 'Tarif flat kurir tidak boleh negatif.',
        ]);

        Setting::setMany([
            'shipping_courier_enabled' => $request->boolean('shipping_courier_enabled'),
            'shipping_pickup_enabled' => $request->boolean('shipping_pickup_enabled'),
            'shipping_flat_fee' => (string) $validated['shipping_flat_fee'],
            'shipping_coverage_area' => $validated['shipping_coverage_area'] ?? '',
            'service_pickup_enabled' => $request->boolean('service_pickup_enabled'),
            'service_pickup_area' => $validated['service_pickup_area'] ?? '',
            'service_pickup_fee_note' => $validated['service_pickup_fee_note'] ?? '',
            'booking_terms_text' => $validated['booking_terms_text'] ?? '',
        ], 'shipping');

        return redirect()->route('admin.settings.index', ['tab' => 'shipping'])
            ->with('status', 'Pengaturan Pengiriman & Layanan berhasil disimpan!');
    }
}
