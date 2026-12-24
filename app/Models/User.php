<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'google_id', 'username', 'password', 'role', 'avatar', 'phone', 'bio'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getFormattedIdAttribute(): string
    {
        return '#USR-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getAvatarUrlAttribute(): string
    {
        if (! empty($this->avatar)) {
            if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://') || str_starts_with($this->avatar, 'images/') || str_starts_with($this->avatar, 'storage/')) {
                return asset($this->avatar);
            }

            return asset('storage/'.$this->avatar);
        }

        return '';
    }

    /**
     * Username/email akun internal toko yang tidak boleh diklaim pengguna biasa.
     *
     * @var list<string>
     */
    public const RESERVED_USERNAMES = ['superadmin', 'admin', 'staff'];

    /** @var list<string> */
    public const RESERVED_EMAILS = [
        'superadmin@meowpetshop.com',
        'admin@meowpetshop.com',
        'staff@meowpetshop.com',
    ];

    public function isSuperAdmin(): bool
    {
        // Hak superadmin hanya berasal dari role, bukan username/email yang
        // bisa dipilih bebas saat register atau edit profil.
        return $this->role === 'superadmin';
    }

    /**
     * Aturan validasi: tolak username reserved (kecuali nilai yang sudah dimiliki akun ini).
     */
    public static function reservedUsernameRule(?string $current = null): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) use ($current): void {
            if (is_string($value) && $value !== ''
                && strtolower($value) !== strtolower((string) $current)
                && in_array(strtolower($value), self::RESERVED_USERNAMES, true)) {
                $fail('Username tersebut reserved untuk akun internal toko dan tidak dapat digunakan.');
            }
        };
    }

    /**
     * Aturan validasi: tolak email reserved (kecuali nilai yang sudah dimiliki akun ini).
     */
    public static function reservedEmailRule(?string $current = null): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) use ($current): void {
            if (is_string($value) && $value !== ''
                && strtolower($value) !== strtolower((string) $current)
                && in_array(strtolower($value), self::RESERVED_EMAILS, true)) {
                $fail('Email tersebut reserved untuk akun internal toko dan tidak dapat digunakan.');
            }
        };
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'staff']) || $this->isSuperAdmin();
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'pelanggan';
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
