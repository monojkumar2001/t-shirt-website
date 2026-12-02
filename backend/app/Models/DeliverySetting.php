<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliverySetting extends Model
{
    protected $fillable = [
        'mode',
        'inside_charge',
        'outside_charge',
        'free_above',
        'default_charge',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'inside_charge' => 'decimal:2',
            'outside_charge' => 'decimal:2',
            'free_above' => 'decimal:2',
            'default_charge' => 'decimal:2',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'mode' => 'regular',
            'inside_charge' => 60,
            'outside_charge' => 120,
            'default_charge' => 120,
        ]);
    }
}
