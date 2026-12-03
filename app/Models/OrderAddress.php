<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderAddress extends Model
{
    protected $table = 'order_addresses';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'order_id',
        'address_type',
        'first_name',
        'last_name',
        'address_line1',
        'address_line2',
        'region',
        'city',
        'postal_code',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
