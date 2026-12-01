<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            $setting = static::query()->where('key', $key)->first();

            return $setting?->value ?? $default;
        });
    }

    public static function putValue(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget("setting.{$key}");
        Cache::forever("setting.{$key}", $value);
    }

    public static function themeDefaults(): array
    {
        return [
            'wall' => '#e8e1d6',
            'floor' => '#a89e91',
            'wood' => '#bc9f7c',
            'feature' => '#26342d',
            'metal' => '#b8955a',
            'glow' => '#ffd49a',
            'ink' => '#111111',
            'logo_ink' => '#efe5cf',
            'ok' => '#2f9e4f',
        ];
    }

    public static function theme(): array
    {
        return array_merge(static::themeDefaults(), static::getValue('theme', []));
    }
}
