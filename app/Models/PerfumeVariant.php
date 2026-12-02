<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerfumeVariant extends Model
{
    public const SIZES = ['10ml', '30ml', '50ml'];

    protected $fillable = [
        'perfume_id',
        'size_label',
        'price',
        'unit_cost',
        'stock_qty',
        'sku',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'stock_qty' => 'integer',
        ];
    }

    public function perfume(): BelongsTo
    {
        return $this->belongsTo(Perfume::class);
    }
}
