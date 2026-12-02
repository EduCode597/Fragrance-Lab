<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'email',
        'first_name',
        'last_name',
        'phone',
        'newsletter_opt_in',
        'default_region',
        'default_city',
    ];

    protected function casts(): array
    {
        return [
            'newsletter_opt_in' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
