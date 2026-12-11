<?php

namespace App\Models\Catalog;

use App\Models\Product;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Additive extends Model
{
    use HasUuids;

    protected $fillable = [
        'source_tag',
        'name',
        'description',
    ];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'additive_product',
            'additive_id',
            'product_id'
        );
    }
}
