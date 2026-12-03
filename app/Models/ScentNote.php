<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ScentNote extends Model
{
    protected $table = 'scent_notes';

    public $timestamps = false;

    protected $fillable = [
        'name',
    ];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_scent_notes', 'scent_note_id', 'product_id');
    }
}
