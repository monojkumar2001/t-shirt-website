<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = ['slug', 'name', 'code', 'sort_order'];

    public function states(): HasMany
    {
        return $this->hasMany(State::class);
    }
}
