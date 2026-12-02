<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class District extends Model
{
    protected $fillable = ['state_id', 'slug', 'name', 'code', 'sort_order'];

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function deliveryCharge(): HasOne
    {
        return $this->hasOne(DeliveryDistrictCharge::class);
    }
}
