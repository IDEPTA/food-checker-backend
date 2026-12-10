<?php

namespace App\Models;

use App\Enums\Country;
use App\Enums\NovaGroup;
use App\Enums\NutriscoreGrade;
use App\Models\Shared\File;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Product extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'barcode',
        'name',
        'brands',
        'quantity',
        'lang',
        'ingredients_text',
        'countries',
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
            'countries' => AsEnumCollection::of(Country::class),
            'allergens_tags' => 'array',
            'traces_tags' => 'array',
            'additives_tags' => 'array',
            'nutriments' => 'array',
            'nutriscore_grade' => NutriscoreGrade::class,
            'nutriscore_score' => 'integer',
            'nova_group' => NovaGroup::class,
            'raw_data' => 'array',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_product', 'product_id', 'category_id');
    }

    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'model');
    }
}
