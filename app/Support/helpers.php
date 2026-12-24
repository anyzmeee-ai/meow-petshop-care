<?php

use App\Models\Setting;

if (! function_exists('store_setting')) {
    /**
     * Retrieve a store setting from cache/database, falling back to config('store.*') or $default.
     */
    function store_setting(string $key, mixed $default = null): mixed
    {
        $fallback = func_num_args() >= 2 ? $default : config('store.'.$key);

        return Setting::getValue($key, $fallback);
    }
}
