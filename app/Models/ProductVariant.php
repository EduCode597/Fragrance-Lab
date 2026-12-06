<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $table = 'product_variants';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'size_ml',
        'price',
        'stock_quantity',
    ];

    protected function casts(): array
    {
        return [
            'size_ml' => 'integer',
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
