<?php

namespace App\Models\Catalog;

use App\Models\Product;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Allergen extends Model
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
            'allergen_product',
            'allergen_id',
            'product_id'
        );
    }

    public function traceProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'allergen_trace_product', 'allergen_id', 'product_id');
    }
}
