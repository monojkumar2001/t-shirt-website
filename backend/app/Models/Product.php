<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'slug',
        'product_code',
        'title',
        'kind',
        'description',
        'price_cents',
        'buy_price_cents',
        'old_price_cents',
        'stock_quantity',
        'sold_count',
        'warranty',
        'return_policy',
        'whatsapp_number',
        'delivery_time',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'currency',
        'cutout_path',
        'cutout_width',
        'cutout_height',
        'is_active',
        'show_in_vitrine',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_in_vitrine' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function colors(): BelongsToMany
    {
        return $this->belongsToMany(Color::class)->orderBy('sort_order')->orderBy('name');
    }

    public function sizes(): BelongsToMany
    {
        return $this->belongsToMany(Size::class)->orderBy('sort_order')->orderBy('name');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(ProductDetail::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Record units sold by a new order: sold_count always goes up (it
     * powers the "X sold" storefront display); stock_quantity only goes
     * down when the admin enabled "Maintain Stock" in Shop Setting.
     */
    public function recordSale(int $quantity, bool $maintainStock): void
    {
        if ($quantity <= 0) {
            return;
        }

        $this->increment('sold_count', $quantity);

        if ($maintainStock) {
            $this->decrement('stock_quantity', $quantity);
        }
    }

    public function formattedPrice(): string
    {
        return self::formatMoney($this->price_cents);
    }

    public function formattedBuyPrice(): ?string
    {
        return $this->buy_price_cents === null ? null : self::formatMoney($this->buy_price_cents);
    }

    public function formattedOldPrice(): ?string
    {
        return $this->old_price_cents === null ? null : self::formatMoney($this->old_price_cents);
    }

    /** Indian Rupee format: ₹ + Indian digit grouping (e.g. ₹1,65,000.00) */
    public static function formatMoney(int $cents): string
    {
        $rupees = intdiv($cents, 100);
        $paise = abs($cents % 100);
        $digits = (string) $rupees;

        if (strlen($digits) > 3) {
            $lastThree = substr($digits, -3);
            $rest = substr($digits, 0, -3);
            $parts = [];
            while (strlen($rest) > 2) {
                array_unshift($parts, substr($rest, -2));
                $rest = substr($rest, 0, -2);
            }
            if ($rest !== '') {
                array_unshift($parts, $rest);
            }
            $digits = implode(',', $parts).','.$lastThree;
        }

        return '₹'.$digits.'.'.str_pad((string) $paise, 2, '0', STR_PAD_LEFT);
    }
}
