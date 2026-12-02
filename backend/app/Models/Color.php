<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    protected $fillable = ['slug', 'name', 'hex_code', 'sort_order'];
}
