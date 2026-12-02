<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Perfume extends Model
{
    use SoftDeletes;

    public const GENDERS = [
        'him' => 'For Him',
        'her' => 'For Her',
        'all' => 'For All',
    ];

    protected $fillable = [
        'name',
        'slug',
        'gender',
        'inspired_by',
        'image_path',
        'description',
        'is_best_seller',
        'is_new_arrival',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_best_seller' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scentNotes(): BelongsToMany
    {
        return $this->belongsToMany(ScentNote::class, 'perfume_scent_note');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(PerfumeVariant::class)->orderBy('price');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
