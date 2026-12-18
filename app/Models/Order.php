<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'customer_name',
        'customer_phone',
        'delivery_method',
        'shipping_address',
        'shipping_maps_link',
        'shipping_notes',
        'shipping_cost',
        'total_amount',
        'unique_code',
        'final_amount',
        'payment_method',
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
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'shipping_cost' => 'integer',
            'total_amount' => 'integer',
            'unique_code' => 'integer',
            'final_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedTotalAmountAttribute(): string
    {
        return 'Rp '.number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedFinalAmountAttribute(): string
    {
        $amount = $this->final_amount > 0 ? $this->final_amount : $this->total_amount;

        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (! empty($this->payment_proof)) {
            return asset('storage/'.$this->payment_proof);
        }

        return null;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'qris' => 'QRIS (Toko)',
            'bank_transfer', 'transfer' => 'Transfer Bank Manual',
            'cod' => 'Bayar di Tempat (COD)',
            default => ucfirst(str_replace('_', ' ', (string) $this->payment_method)),
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'pending_verification' => 'Menunggu Verifikasi Admin',
            'paid' => 'Lunas / Terverifikasi',
            'rejected' => 'Pembayaran Ditolak',
            default => $this->payment_method === 'cod' ? 'Bayar di Tempat (COD)' : 'Belum Bayar',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Konfirmasi',
            'processing' => 'Sedang Diproses',
            'shipping' => $this->delivery_method === 'delivery' ? 'Dalam Pengiriman' : 'Siap Diambil di Toko',
            'completed' => 'Pesanan Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst((string) $this->status),
        };
    }

    public function getCostBreakdownNoteAttribute(): string
    {
        $shippingText = $this->shipping_cost > 0
            ? 'ongkir Rp '.number_format($this->shipping_cost, 0, ',', '.')
            : ($this->delivery_method === 'pickup' ? 'Gratis Ongkir (Ambil di Toko)' : 'Gratis Ongkir');

        if ($this->shipping_cost > 0 && $this->unique_code > 0) {
            return 'Termasuk '.$shippingText.' & kode unik Rp '.number_format($this->unique_code, 0, ',', '.');
        }

        if ($this->shipping_cost > 0) {
            return 'Termasuk '.$shippingText;
        }

        if ($this->unique_code > 0) {
            return $shippingText.' & kode unik Rp '.number_format($this->unique_code, 0, ',', '.');
        }

        return $shippingText;
    }
}
