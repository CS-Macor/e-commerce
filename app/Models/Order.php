<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'subtotal',
        'total',
        'currency',
        'exchange_rate',
        'status',
        'payment_status',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
            'exchange_rate' => 'decimal:2',
        ];
    }

    // An order belongs to one customer
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // An order contains multiple order items
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
