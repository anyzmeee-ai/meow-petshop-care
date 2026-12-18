<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Informasi & Kontak Toko (Single Source of Truth)
    |--------------------------------------------------------------------------
    |
    | Seluruh nama toko, alamat operasional, nomor WhatsApp, email, dan jam
    | operasional diambil dari file .env agar mudah diperbarui dari satu tempat.
    |
    */

    'name' => env('STORE_NAME', 'MEOW Pet Shop n Care'),

    'address' => env('STORE_ADDRESS', 'Jl. Jatiwinangun No. 27, Purwokerto Lor, Purwokerto Timur'),

    'address_full' => env(
        'STORE_ADDRESS_FULL',
        'Jl. Jatiwinangun No. 27, Purwokerto Lor, Kec. Purwokerto Tim., Kabupaten Banyumas, Jawa Tengah 53114'
    ),

    'phone_display' => env('STORE_PHONE_DISPLAY', '0811-2688-848'),

    'whatsapp_number' => preg_replace('/\D+/', '', (string) env('STORE_WHATSAPP_NUMBER', '628112688848')) ?: '628112688848',

    'email' => env('STORE_EMAIL', 'kontak@meowpetshop.com'),

    'open_hours' => env('STORE_OPEN_HOURS', 'Setiap Hari 07.00 - 20.00 WIB'),

    'open_hours_time' => env('STORE_OPEN_HOURS_TIME', '07.00 - 20.00 WIB'),

    'maps_url' => env('STORE_MAPS_URL', 'https://maps.google.com/?q=H6HV%2BW6+Purwokerto+Lor,+Kabupaten+Banyumas,+Jawa+Tengah'),

    'lead_vet_name' => env('STORE_LEAD_VET_NAME', 'drh. Ratih Pangestika'),

    'lead_vet_initials' => env('STORE_LEAD_VET_INITIALS', 'RP'),

    'lead_vet_hours' => env('STORE_LEAD_VET_HOURS', 'Praktik: 13.00 - 20.00 WIB'),

    'hotel_rooms' => [
        ['code' => 'V-01', 'tier' => 'vip', 'label' => 'VIP-01'],
        ['code' => 'V-02', 'tier' => 'vip', 'label' => 'VIP-02'],
        ['code' => 'V-03', 'tier' => 'vip', 'label' => 'VIP-03'],
        ['code' => 'V-04', 'tier' => 'vip', 'label' => 'VIP-04'],
        ['code' => 'V-05', 'tier' => 'vip', 'label' => 'VIP-05'],
        ['code' => 'STD-01', 'tier' => 'standard', 'label' => 'Standard-01'],
        ['code' => 'STD-02', 'tier' => 'standard', 'label' => 'Standard-02'],
        ['code' => 'STD-03', 'tier' => 'standard', 'label' => 'Standard-03'],
        ['code' => 'STD-04', 'tier' => 'standard', 'label' => 'Standard-04'],
        ['code' => 'STD-05', 'tier' => 'standard', 'label' => 'Standard-05'],
    ],

];
