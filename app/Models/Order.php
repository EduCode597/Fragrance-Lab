<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'pending',
        'paid',
        'processing',
        'shipped',
        'delivered',
        'cancelled',
    ];

    public const PAYMENT_METHODS = [
        'QRPh',
        'Credit or debit card',
        'Cash on delivery',
    ];

    protected $fillable = [
        'order_number',
        'customer_id',
        'status',
        'payment_method',
        'discount_code',
        'subtotal',
        'discount_amount',
        'shipping_fee',
        'total',
        'shipping_address',
        'shipping_apt',
        'shipping_region',
        'shipping_city',
        'shipping_postal_code',
        'billing_same_as_shipping',
        'billing_address',
        'billing_city',
        'billing_postal_code',
        'notes',
        'placed_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'billing_same_as_shipping' => 'boolean',
            'placed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
