<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'pet_type',
        'image',
        'is_featured',
        'is_vet_recommended',
        'is_active',
    ];

    protected $attributes = [
        'pet_type' => 'all',
        'is_vet_recommended' => false,
    ];

    protected $appends = [
        'image_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_vet_recommended' => 'boolean',
            'is_active' => 'boolean',
            'price' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getBrandSlugAttribute(): string
    {
        $name = strtolower($this->name);
        if (str_contains($name, 'royal canin')) {
            return 'royal-canin';
        }
        if (str_contains($name, 'nature bridge')) {
            return 'nature-bridge';
        }
        if (str_contains($name, 'pro plan')) {
            return 'pro-plan';
        }
        if (str_contains($name, 'whiskas')) {
            return 'whiskas';
        }
        if (str_contains($name, 'advocate')) {
            return 'advocate';
        }
        if (str_contains($name, 'me-o') || str_contains($name, 'meo')) {
            return 'me-o';
        }
        if (str_contains($name, 'bravecto')) {
            return 'bravecto';
        }
        if (str_contains($name, 'bolt')) {
            return 'bolt';
        }

        return 'lainnya';
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public static function fallbackImageUrl(): string
    {
        return asset('images/product-placeholder.svg');
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return self::fallbackImageUrl();
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'storage/')) {
            return asset($this->image);
        }

        if (str_starts_with($this->image, 'products/')) {
            return asset('storage/'.$this->image);
        }

        return asset($this->image);
    }

    public function getOriginalPriceAttribute(): ?int
    {
        if ($this->is_featured) {
            return (int) (ceil(($this->price * 1.15) / 1000) * 1000);
        }

        return null;
    }

    public function getRatingAttribute(): float
    {
        return 4.9;
    }

    public function getSoldCountAttribute(): int
    {
        return 100 + ($this->id * 17);
    }
}
