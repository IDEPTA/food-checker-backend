<?php

use App\Enums\NovaGroup;
use App\Enums\NutriscoreGrade;
use App\Models\Product;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(LazilyRefreshDatabase::class);

/**
 * @param  array<string, string>  $overrides
 * @return resource
 */
function productImportCsv(array $overrides = [])
{
    $row = array_replace([
        'code' => '0012345678905',
        'product_name' => '[{"lang":"ru","text":"&quot;Бри&quot; плавленый сыр"}]',
        'brands' => 'Сыр &amp; Ко',
        'quantity' => '100&#x20;г',
        'lang' => 'ru',
        'ingredients_text' => '[{"lang":"ru","text":"Молоко, соль &amp; сливки"}]',
        'categories_tags' => '["en:cheeses"]',
        'countries_tags' => '["en:russia"]',
        'allergens_tags' => '["en:milk"]',
        'traces_tags' => '',
        'additives_tags' => '',
        'nutriments' => '{"fat_100g":20}',
        'nutrition_data_per' => '100g',
        'serving_size' => '25&#32;г',
        'nutriscore_grade' => 'd',
        'nutriscore_score' => '-1',
        'nova_group' => '4',
        'images' => '[{"key":"front_ru","rev":1,"sizes":{"400":{}}}]',
    ], $overrides);
    $disk = Storage::fake('product-import');
    app()->useStoragePath($disk->path(''));
    $disk->makeDirectory('app/imports');
    $file = fopen(storage_path('app/imports/food-ru-by.csv'), 'w+b');
    fputcsv($file, array_keys($row), escape: '');
    fputcsv($file, array_values($row), escape: '');
    fflush($file);

    return $file;
}

test('imports decoded text after parsing localized CSV values and keeps the original data', function (string $name) {
    $file = productImportCsv(['product_name' => $name]);

    try {
        $this->artisan('products:import')
            ->assertSuccessful();

        $this->assertDatabaseHas('products', [
            'barcode' => '0012345678905',
            'name' => '"Бри" плавленый сыр',
            'brands' => 'Сыр & Ко',
            'quantity' => '100 г',
            'ingredients_text' => 'Молоко, соль & сливки',
            'serving_size' => '25 г',
            'nutriscore_score' => -1,
            'raw_data->product_name' => $name,
            'raw_data->brands' => 'Сыр &amp; Ко',
            'nutriments->fat_100g' => 20,
        ]);
        $this->assertDatabaseHas('files', [
            'model_type' => Product::class,
            'model_id' => Product::sole()->id,
            'disk' => 'external',
            'path' => 'https://images.openfoodfacts.org/images/products/001/234/567/8905/front_ru.1.400.jpg',
        ]);
    } finally {
        fclose($file);
    }
})->with([
    'JSON' => ['[{"lang":"en","text":"Cheese"},{"lang":"ru","text":"&quot;Бри&quot; плавленый сыр"}]'],
    'DuckDB' => ['[{lang: ru, text: &quot;Бри&quot; плавленый сыр}]'],
]);

test('updates existing products on repeated import without duplicating products or images', function () {
    $file = productImportCsv();

    try {
        $this->artisan('products:import')->assertSuccessful();
        $product = Product::sole();
        $product->update(['name' => '&quot;Бри&quot; плавленый сыр']);

        $this->artisan('products:import')->assertSuccessful();

        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseCount('files', 1);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => '"Бри" плавленый сыр']);
    } finally {
        fclose($file);
    }
});

test('validates a CSV without saving products or image references in dry run mode', function () {
    $file = productImportCsv();

    try {
        $this->artisan('products:import', ['--dry-run' => true])
            ->assertSuccessful();

        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseCount('files', 0);
    } finally {
        fclose($file);
    }
});

test('falls back from decoded blank translations and preserves empty text as null', function () {
    $file = productImportCsv([
        'product_name' => '[{"lang":"ru","text":"&#32;"},{"lang":"main","text":"Cheese &amp; cream"}]',
        'ingredients_text' => '[{"lang":"ru","text":"&#x20;"}]',
        'brands' => '&#32;',
    ]);

    try {
        $this->artisan('products:import')->assertSuccessful();

        $this->assertDatabaseHas('products', [
            'name' => 'Cheese & cream',
            'ingredients_text' => null,
            'brands' => null,
        ]);
    } finally {
        fclose($file);
    }
});

test('imports NOVA and Nutri-Score as enum values', function (string $group, string $grade, ?NovaGroup $expectedGroup, ?NutriscoreGrade $expectedGrade) {
    $file = productImportCsv(['nova_group' => $group, 'nutriscore_grade' => $grade]);

    try {
        $this->artisan('products:import')->assertSuccessful();

        $product = Product::sole();
        expect($product->nova_group)->toBe($expectedGroup);
        expect($product->nutriscore_grade)->toBe($expectedGrade);
    } finally {
        fclose($file);
    }
})->with([
    'group 1 and grade A' => ['1', 'a', NovaGroup::Unprocessed, NutriscoreGrade::A],
    'group 2 and grade B' => ['2', 'b', NovaGroup::CulinaryIngredients, NutriscoreGrade::B],
    'group 3 and grade C' => ['3', 'c', NovaGroup::Processed, NutriscoreGrade::C],
    'group 4 and grade D' => ['4', 'd', NovaGroup::UltraProcessed, NutriscoreGrade::D],
    'grade E with uppercase input' => ['4', ' E ', NovaGroup::UltraProcessed, NutriscoreGrade::E],
    'unknown grade' => ['1', 'unknown', NovaGroup::Unprocessed, NutriscoreGrade::Unknown],
    'not applicable grade' => ['2', 'not-applicable', NovaGroup::CulinaryIngredients, NutriscoreGrade::NotApplicable],
    'missing values' => ['', '', null, null],
]);

test('rejects invalid classification values before saving the product', function (string $field, string $value, string $message) {
    $file = productImportCsv([$field => $value]);

    try {
        $this->artisan('products:import')
            ->expectsOutputToContain($message)
            ->assertFailed();

        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseCount('files', 0);
    } finally {
        fclose($file);
    }
})->with([
    'NOVA zero' => ['nova_group', '0', 'nova_group must be between 1 and 4'],
    'NOVA above range' => ['nova_group', '5', 'nova_group must be between 1 and 4'],
    'NOVA fraction' => ['nova_group', '1.5', 'nova_group must be an integer'],
    'invalid grade' => ['nutriscore_grade', 'f', 'invalid nutriscore_grade: f'],
]);
