<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    /**
     * Label status reservasi terpusat agar sinkron antara Admin dan Portal Pelanggan.
     *
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'picked_up' => 'Anabul Dijemput',
        'in_progress' => 'Sedang Dilayani',
        'delivering' => 'Sedang Diantar Pulang',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = [
        'booking_code',
        'user_id',
        'service_package_id',
        'hotel_room_id',
        'customer_name',
        'customer_phone',
        'pet_name',
        'pet_type',
        'pet_weight',
        'special_notes',
        'booking_date',
        'check_out_date',
        'session_time',
        'duration_days',
        'duration_nights',
        'service_method',
        'pickup_address',
        'pickup_maps_link',
        'delivery_fee',
        'total_price',
        'payment_method',
        'unique_code',
        'final_amount',
        'payment_proof',
        'payment_status',
        'payment_notes',
        'status',
    ];

    protected $appends = [
        'payment_proof_url',
        'payment_method_label',
        'payment_status_label',
        'status_label',
        'formatted_final_amount',
        'session_slot_label',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pet_weight' => 'decimal:2',
            'booking_date' => 'date',
            'check_out_date' => 'date',
            'duration_days' => 'integer',
            'duration_nights' => 'integer',
            'delivery_fee' => 'integer',
            'total_price' => 'integer',
            'unique_code' => 'integer',
            'final_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function servicePackage(): BelongsTo
    {
        return $this->belongsTo(ServicePackage::class);
    }

    public function hotelRoom(): BelongsTo
    {
        return $this->belongsTo(HotelRoom::class);
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return 'Rp '.number_format($this->total_price, 0, ',', '.');
    }

    public function getFormattedFinalAmountAttribute(): string
    {
        return 'Rp '.number_format((float) ($this->final_amount ?: $this->total_price ?: 0), 0, ',', '.');
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if ($this->payment_proof) {
            return asset('storage/'.$this->payment_proof);
        }

        return null;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'qris' => 'QRIS (Toko)',
            'bank_transfer', 'transfer' => 'Transfer Bank Manual',
            'pay_on_site', 'cod' => 'Bayar di Kasir / Tempat',
            default => ucfirst(str_replace('_', ' ', (string) $this->payment_method)),
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'pending_verification' => 'Menunggu Verifikasi Admin',
            'paid' => 'Lunas / Terverifikasi',
            'rejected' => 'Pembayaran Ditolak',
            default => $this->payment_method === 'pay_on_site' ? 'Bayar di Kasir' : 'Belum Bayar',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getFormattedPetWeightAttribute(): string
    {
        $weight = (float) ($this->pet_weight ?? 3.5);

        return rtrim(rtrim(number_format($weight, 2, ',', '.'), '0'), ',').' kg';
    }

    /**
     * Label jadwal sesi beserta jam spesifik dari catatan booking atau rentang jam default.
     */
    public function getSessionSlotLabelAttribute(): string
    {
        $sessionRaw = trim((string) ($this->session_time ?? ''));
        if (preg_match('/^\d{2}:\d{2}$/', $sessionRaw)) {
            return $sessionRaw.' WIB';
        }

        $notes = (string) ($this->special_notes ?? '');
        if (preg_match('/Slot Jam:\s*([^|]+)/i', $notes, $matches)) {
            $slot = trim($matches[1]);
            if ($slot !== '') {
                return $slot;
            }
        }

        return match (strtolower($sessionRaw)) {
            'pagi' => 'Pagi (09:00-12:00 WIB)',
            'siang' => 'Siang (13:00-15:00 WIB)',
            'sore' => 'Sore (15:00-19:00 WIB)',
            default => $sessionRaw !== '' ? ucfirst($sessionRaw) : '-',
        };
    }
}
