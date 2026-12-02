<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'perfume_id',
        'perfume_variant_id',
        'perfume_name',
        'gender',
        'size_label',
        'quantity',
        'unit_price',
        'unit_cost',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function perfume(): BelongsTo
    {
        return $this->belongsTo(Perfume::class)->withTrashed();
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(PerfumeVariant::class, 'perfume_variant_id');
    }
}
