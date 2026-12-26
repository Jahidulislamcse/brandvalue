<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
        'type',
    ];

    /**
     * Get all settings as a cached key => value associative array.
     */
    public static function allMap(): array
    {
        return Cache::rememberForever('site_settings_map', function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    /**
     * Retrieve a setting value by key.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $map = static::allMap();
        return $map[$key] ?? $default;
    }

    /**
     * Clear the cached settings map.
     */
    public static function clearCache(): void
    {
        Cache::forget('site_settings_map');
    }
}
