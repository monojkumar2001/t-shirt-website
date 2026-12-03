<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'phone',
        'email',
        'address',
        'ip_address',
        'status',
        'channel',
        'payment_method',
        'payment_status',
        'delivery_area',
        'subtotal',
        'discount',
        'vat',
        'vat_rate',
        'delivery_charge',
        'total',
        'internal_note',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'vat' => 'decimal:2',
            'vat_rate' => 'decimal:2',
            'delivery_charge' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    /** @return array<string, string> */
    public static function statuses(): array
    {
        return [
            'pending' => 'Pending',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'pre_order' => 'Pre-order',
            'hold' => 'Hold',
            'scheduled' => 'Scheduled',
            'return_parcel' => 'Return parcel',
            'cancelled' => 'Cancelled',
        ];
    }

    public function statusLabel(): string
    {
        return static::statuses()[$this->status] ?? ucfirst($this->status);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function formatRupees(float|string|null $amount): string
    {
        return Product::formatMoney((int) round(((float) ($amount ?? 0)) * 100));
    }

    public function formattedTotal(): string
    {
        return static::formatRupees($this->total);
    }
}
