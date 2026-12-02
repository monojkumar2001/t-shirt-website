<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryDistrictCharge extends Model
{
    protected $fillable = ['district_id', 'charge'];

    protected function casts(): array
    {
        return [
            'charge' => 'decimal:2',
        ];
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}
