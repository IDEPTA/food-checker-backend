<?php

namespace App\Models;

use App\Models\Shared\File;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Products extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'barcode',
        'name',
        'brands',
        'quantity',
        'lang',
        'ingredients_text',
        'categories_tags',
        'countries_tags',
        'allergens_tags',
        'traces_tags',
        'additives_tags',
        'nutriments',
        'nutrition_data_per',
        'serving_size',
        'nutriscore_grade',
        'nutriscore_score',
        'nova_group',
        'raw_data',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'categories_tags' => 'array',
            'countries_tags' => 'array',
            'allergens_tags' => 'array',
            'traces_tags' => 'array',
            'additives_tags' => 'array',
            'nutriments' => 'array',
            'nutriscore_score' => 'integer',
            'nova_group' => 'integer',
            'raw_data' => 'array',
        ];
    }

    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'model');
    }
}
