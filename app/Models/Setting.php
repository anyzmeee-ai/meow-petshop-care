<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class Setting extends Model
{
    public const CACHE_KEY = 'store_settings.all';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Retrieve all settings as a cached key => value map.
     *
     * @return array<string, ?string>
     */
    public static function allCached(): array
    {
        try {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            /** @var array<string, ?string> $cached */
            $cached = Cache::rememberForever(self::CACHE_KEY, static function (): array {
                return self::query()
                    ->pluck('value', 'key')
                    ->all();
            });

            return $cached;
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Get a single setting value from cache with fallback.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = self::allCached();

        if (! array_key_exists($key, $settings) || $settings[$key] === null || $settings[$key] === '') {
            return $default;
        }

        return $settings[$key];
    }

    /**
     * Persist multiple settings, invalidate cache, and refresh runtime config.
     *
     * @param  array<string, mixed>  $values
     */
    public static function setMany(array $values, ?string $group = null): void
    {
        DB::transaction(function () use ($values, $group): void {
            foreach ($values as $key => $value) {
                $normalized = is_bool($value)
                    ? ($value ? '1' : '0')
                    : ($value === null ? null : (string) $value);

                self::query()->updateOrCreate(
                    ['key' => $key],
                    ['value' => $normalized, 'group' => $group]
                );
            }
        });

        self::flushCache();
        self::syncToConfig();
    }

    /**
     * Forget the cached settings map.
     */
    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Parse a comma- or newline-separated room code list into hotel room definitions.
     *
     * @return array<int, array{code: string, tier: string, label: string}>
     */
    public static function parseHotelRooms(string $rawList): array
    {
        $codes = array_values(array_filter(array_map(
            static fn (string $item): string => strtoupper(trim($item)),
            preg_split('/[\r\n,]+/', $rawList) ?: []
        )));

        $rooms = [];
        $seen = [];

        foreach ($codes as $code) {
            if (isset($seen[$code])) {
                continue;
            }
            $seen[$code] = true;

            $isVip = str_starts_with($code, 'V-') || str_starts_with($code, 'VIP');
            $rooms[] = [
                'code' => $code,
                'tier' => $isVip ? 'vip' : 'standard',
                'label' => $isVip ? str_replace('V-', 'VIP-', $code) : str_replace('STD-', 'Standard-', $code),
            ];
        }

        return $rooms;
    }

    /**
     * Build two-letter initials from a person's name (ignoring academic prefix like "drh.").
     */
    public static function extractInitials(string $name): string
    {
        $cleaned = preg_replace('/^\s*drh\.?\s*/i', '', trim($name)) ?? trim($name);
        $parts = array_values(array_filter(preg_split('/\s+/', $cleaned) ?: []));

        if (count($parts) >= 2) {
            return strtoupper(mb_substr($parts[0], 0, 1).mb_substr($parts[1], 0, 1));
        }

        if (count($parts) === 1) {
            return strtoupper(mb_substr($parts[0], 0, 2));
        }

        return 'RP';
    }

    /**
     * Overlay persisted database settings onto runtime config('store.*') without touching config files.
     */
    public static function syncToConfig(): void
    {
        $settings = self::allCached();
        if ($settings === []) {
            return;
        }

        $stringKeys = [
            'name',
            'tagline',
            'address',
            'address_full',
            'phone_display',
            'email',
            'open_hours',
            'open_hours_time',
            'maps_url',
            'store_lat',
            'store_lng',
            'lead_vet_name',
            'lead_vet_hours',
        ];

        foreach ($stringKeys as $key) {
            if (isset($settings[$key]) && $settings[$key] !== '') {
                config(["store.{$key}" => $settings[$key]]);
            }
        }

        if (! empty($settings['whatsapp_number'])) {
            $digits = preg_replace('/\D+/', '', (string) $settings['whatsapp_number']);
            if ($digits !== null && $digits !== '') {
                config(['store.whatsapp_number' => $digits]);
            }
        }

        if (! empty($settings['address_full']) && empty($settings['address'])) {
            config(['store.address' => $settings['address_full']]);
        }

        if (! empty($settings['lead_vet_name'])) {
            config(['store.lead_vet_initials' => self::extractInitials((string) $settings['lead_vet_name'])]);
        }

        if (array_key_exists('store_is_open', $settings) && $settings['store_is_open'] !== null && $settings['store_is_open'] !== '') {
            config(['store.is_open' => $settings['store_is_open'] === '1']);
        }

        if (! empty($settings['hotel_rooms_list'])) {
            $parsedRooms = self::parseHotelRooms((string) $settings['hotel_rooms_list']);
            if ($parsedRooms !== []) {
                config(['store.hotel_rooms' => $parsedRooms]);
            }
        }

        if (isset($settings['low_stock_threshold']) && is_numeric($settings['low_stock_threshold'])) {
            config(['store.low_stock_threshold' => max(1, (int) $settings['low_stock_threshold'])]);
        }
    }
}
