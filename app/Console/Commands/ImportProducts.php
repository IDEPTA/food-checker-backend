<?php

namespace App\Console\Commands;

use App\Enums\Country;
use App\Enums\NovaGroup;
use App\Enums\NutriscoreGrade;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shared\File;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use JsonException;
use RuntimeException;

class ImportProducts extends Command
{
    private const array CATALOG_RELATIONS = [
        'allergens_tags' => 'allergens',
        'additives_tags' => 'additives',
        'traces_tags' => 'allergenTraces',
    ];

    protected $signature = 'products:import
                            {--dry-run : Parse the entire file without writing to the database}';

    protected $description = 'Import products from an Open Food Facts CSV file';

    /**
     * @var array<string, string>
     */
    private array $categoryIds = [];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $path = storage_path('app/imports/food-ru-by.csv');

        if (! is_file($path) || ! is_readable($path)) {
            $this->error('CSV file does not exist or is not readable.');

            return self::FAILURE;
        }

        $file = fopen($path, 'rb');
        $processed = 0;
        $saved = 0;
        $imageCount = 0;
        $batch = [];
        $fileBatch = [];
        $categoryBatch = [];
        $catalogBatch = [];

        try {
            if (! $this->option('dry-run')) {
                $this->categoryIds = Category::whereNotNull('source_tag')->pluck('id', 'source_tag')->all();
            }

            $headers = fgetcsv($file, escape: '');

            if ($headers === false || $headers === [null]) {
                throw new RuntimeException('CSV file is empty.');
            }

            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
            $required = array_merge(array_diff((new Product)->getFillable(), ['barcode', 'name', 'raw_data', 'countries']), ['code', 'product_name', 'images', 'categories_tags', 'countries_tags'], array_keys(self::CATALOG_RELATIONS));
            $missing = array_diff($required, $headers);

            if ($missing !== [] || count(array_unique($headers)) !== count($headers)) {
                throw new RuntimeException('Missing or duplicate CSV headers: '.implode(', ', $missing));
            }

            while (($values = fgetcsv($file, escape: '')) !== false) {
                if ($values === [null]) {
                    continue;
                }

                $processed++;

                if (count($values) !== count($headers)) {
                    throw new RuntimeException('Column count does not match the header.');
                }

                $row = array_combine($headers, $values);
                $attributes = $this->productAttributes($row);
                $tags = $this->structuredValue($row['categories_tags']) ?? [];

                if (! array_is_list($tags)) {
                    throw new RuntimeException('categories_tags must be a list.');
                }

                foreach ($tags as $tag) {
                    if (! is_string($tag) || trim($tag) === '') {
                        throw new RuntimeException('categories_tags must contain non-empty strings.');
                    }

                    if (! $this->option('dry-run') && ! isset($this->categoryIds[$tag])) {
                        throw new RuntimeException("Unknown category {$tag}. Run php artisan db:seed --class=CategorySeeder before importing products.");
                    }
                }

                $categoryBatch[$attributes['barcode']] = array_values(array_unique(array_merge($categoryBatch[$attributes['barcode']] ?? [], $tags)));
                foreach (array_keys(self::CATALOG_RELATIONS) as $field) {
                    $catalogBatch[$attributes['barcode']][$field] = $this->catalogTags($row, $field, $attributes['barcode']);
                }
                $batch[$attributes['barcode']] = (new Product($attributes))->getAttributes();
                $fileBatch[$attributes['barcode']] = $this->imageFiles($attributes['barcode'], $row['images']);
                $imageCount += count($fileBatch[$attributes['barcode']]);

                if ($processed % 250 === 0) {
                    $saved += $this->saveBatch($batch, $fileBatch, $categoryBatch, $catalogBatch);
                    $batch = [];
                    $fileBatch = [];
                    $categoryBatch = [];
                    $catalogBatch = [];
                    $this->line("Processed: {$processed}");
                }
            }

            if (! feof($file)) {
                throw new RuntimeException('Could not read the entire CSV file.');
            }

            $saved += $this->saveBatch($batch, $fileBatch, $categoryBatch, $catalogBatch);
        } catch (RuntimeException $exception) {
            $this->error("Record {$processed}: {$exception->getMessage()}");
            $this->warn("Records saved before the error: {$saved}. You can rerun the import after fixing the error.");

            return self::FAILURE;
        } finally {
            fclose($file);
        }

        $this->info($this->option('dry-run')
            ? "Validated {$processed} records. No database changes."
            : "Imported {$processed} records. Existing products were updated by barcode.");
        $this->info("External image references: {$imageCount}.");

        return self::SUCCESS;
    }

    /**
     * @param  array<string, string>  $row
     * @return array<string, mixed>
     */
    private function productAttributes(array $row): array
    {
        $barcode = trim($row['code']);

        if ($barcode === '' || mb_strlen($barcode) > 64) {
            throw new RuntimeException('Missing barcode or barcode longer than 64 characters.');
        }

        $attributes = ['barcode' => $barcode, 'raw_data' => $row];

        foreach (['brands', 'quantity', 'lang', 'nutrition_data_per', 'serving_size'] as $field) {
            $attributes[$field] = $this->decodedText($row[$field]);
        }

        foreach (['lang', 'nutrition_data_per'] as $field) {
            if ($attributes[$field] !== null && mb_strlen($attributes[$field]) > 32) {
                throw new RuntimeException("{$barcode}: {$field} exceeds 32 characters.");
            }
        }

        $attributes['name'] = $this->localizedText($row['product_name'], $row['lang']);
        $attributes['ingredients_text'] = $this->localizedText($row['ingredients_text'], $row['lang']);

        foreach (['nutriments'] as $field) {
            try {
                $attributes[$field] = $this->structuredValue($row[$field]);
            } catch (RuntimeException $exception) {
                throw new RuntimeException("{$barcode}, {$field}: {$exception->getMessage()}", previous: $exception);
            }
        }

        $countryTags = $this->structuredValue($row['countries_tags']);
        $countries = [];

        if ($countryTags !== null && ! array_is_list($countryTags)) {
            throw new RuntimeException("{$barcode}: countries_tags must be a list.");
        }

        foreach ($countryTags ?? [] as $tag) {
            if (! is_string($tag)) {
                throw new RuntimeException("{$barcode}: countries_tags must contain strings.");
            }

            $country = Country::fromImportTag(trim($tag))
                ?? throw new RuntimeException("{$barcode}: unsupported country tag: {$tag}.");
            $countries[$country->value] = $country;
        }

        $attributes['countries'] = $countryTags === null ? null : array_values($countries);

        foreach (['nutriscore_score', 'nova_group'] as $field) {
            $value = trim($row[$field]);

            if ($value !== '' && filter_var($value, FILTER_VALIDATE_INT) === false) {
                throw new RuntimeException("{$barcode}: {$field} must be an integer.");
            }

            $attributes[$field] = $value === '' ? null : (int) $value;
        }

        if ($attributes['nova_group'] !== null) {
            $attributes['nova_group'] = NovaGroup::tryFrom($attributes['nova_group'])
                ?? throw new RuntimeException("{$barcode}: nova_group must be between 1 and 4.");
        }

        $grade = $this->decodedText($row['nutriscore_grade']);
        $attributes['nutriscore_grade'] = $grade === null
            ? null
            : (NutriscoreGrade::tryFrom(strtolower($grade))
                ?? throw new RuntimeException("{$barcode}: invalid nutriscore_grade: {$grade}."));

        if ($attributes['nutriscore_score'] !== null && ($attributes['nutriscore_score'] < -32768 || $attributes['nutriscore_score'] > 32767)) {
            throw new RuntimeException("{$barcode}: nutriscore_score exceeds the smallInteger range.");
        }

        return $attributes;
    }

    /**
     * @param  array<string, string>  $row
     * @return list<string>
     */
    private function catalogTags(array $row, string $field, string $barcode): array
    {
        try {
            $tags = $this->structuredValue($row[$field]) ?? [];
        } catch (RuntimeException $exception) {
            throw new RuntimeException("{$barcode}, {$field}: {$exception->getMessage()}", previous: $exception);
        }

        if (! array_is_list($tags)) {
            throw new RuntimeException("{$barcode}: {$field} must be a list.");
        }

        foreach ($tags as $tag) {
            if (! is_string($tag) || trim($tag) === '' || mb_strlen(trim($tag)) > 255) {
                throw new RuntimeException("{$barcode}: {$field} must contain non-empty strings of at most 255 characters.");
            }
        }

        return array_values(array_unique(array_map(trim(...), $tags)));
    }

    private function localizedText(string $value, string $language): ?string
    {
        $translations = $this->structuredValue($value);

        foreach (array_unique(['ru', 'main', $language]) as $preferredLanguage) {
            foreach ($translations ?? [] as $translation) {
                $text = $this->decodedText($translation['text'] ?? '');

                if (($translation['lang'] ?? null) === $preferredLanguage && $text !== null) {
                    return $text;
                }
            }
        }

        foreach ($translations ?? [] as $translation) {
            $text = $this->decodedText($translation['text'] ?? '');

            if ($text !== null) {
                return $text;
            }
        }

        return null;
    }

    private function decodedText(string $value): ?string
    {
        $text = trim(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return $text === '' ? null : $text;
    }

    /**
     * @param  array<string, array<string, mixed>>  $batch
     * @param  array<string, list<array<string, mixed>>>  $fileBatch
     * @param  array<string, list<string>>  $categoryBatch
     * @param  array<string, array{allergens_tags: list<string>, additives_tags: list<string>, traces_tags: list<string>}>  $catalogBatch
     */
    private function saveBatch(array $batch, array $fileBatch, array $categoryBatch, array $catalogBatch): int
    {
        if ($batch === [] || $this->option('dry-run')) {
            return 0;
        }

        DB::transaction(function () use ($batch, $fileBatch, $categoryBatch, $catalogBatch): void {
            Product::upsert(array_values($batch), ['barcode'], array_diff(array_keys(reset($batch)), ['barcode']));

            $products = Product::whereIn('barcode', array_keys($batch))->pluck('id', 'barcode');
            foreach (self::CATALOG_RELATIONS as $field => $relationship) {
                $this->saveCatalogRelations((new Product)->{$relationship}(), $field, $catalogBatch, $products->all());
            }
            $files = [];
            $categoryLinks = [];

            foreach ($categoryBatch as $barcode => $tags) {
                foreach ($tags as $tag) {
                    $categoryLinks[] = [
                        'category_id' => $this->categoryIds[$tag],
                        'product_id' => $products[$barcode],
                    ];
                }
            }

            foreach (array_chunk($categoryLinks, 500) as $chunk) {
                DB::table('category_product')->insertOrIgnore($chunk);
            }

            foreach ($fileBatch as $barcode => $images) {
                foreach ($images as $image) {
                    $files[] = array_merge($image, [
                        'model_type' => (new Product)->getMorphClass(),
                        'model_id' => $products[$barcode],
                    ]);
                }
            }

            foreach (array_chunk($files, 500) as $chunk) {
                File::upsert($chunk, ['model_type', 'model_id', 'disk', 'path'], ['original_name', 'mime']);
            }
        });

        return count($batch);
    }

    /**
     * @param  array<string, array{allergens_tags: list<string>, additives_tags: list<string>, traces_tags: list<string>}>  $catalogBatch
     * @param  array<string, string>  $productIds
     */
    private function saveCatalogRelations(BelongsToMany $relation, string $field, array $catalogBatch, array $productIds): void
    {
        $catalogTags = [];
        $productTags = [];

        foreach ($catalogBatch as $barcode => $attributes) {
            $tags = $attributes[$field];
            $productTags[$barcode] = $tags;

            foreach ($tags as $tag) {
                $catalogTags[$tag] = true;
            }
        }

        $catalogIds = $catalogTags === []
            ? []
            : $relation->getRelated()->newQuery()->whereIn('source_tag', array_keys($catalogTags))->pluck('id', 'source_tag')->all();

        $missingTags = array_diff(array_keys($catalogTags), array_keys($catalogIds));

        if ($missingTags !== []) {
            throw new RuntimeException('Unknown '.$field.': '.implode(', ', $missingTags).'. Add them to ProductCatalogSeeder and run php artisan db:seed --class=ProductCatalogSeeder before importing products.');
        }

        $links = [];

        foreach ($productTags as $barcode => $tags) {
            foreach ($tags as $tag) {
                $links[] = [
                    $relation->getForeignPivotKeyName() => $productIds[$barcode],
                    $relation->getRelatedPivotKeyName() => $catalogIds[$tag],
                ];
            }
        }

        DB::table($relation->getTable())
            ->whereIn($relation->getForeignPivotKeyName(), array_values($productIds))
            ->delete();

        foreach (array_chunk($links, 500) as $chunk) {
            DB::table($relation->getTable())->insert($chunk);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function imageFiles(string $barcode, string $value): array
    {
        $images = $this->structuredValue($value) ?? [];
        $files = [];
        $folder = preg_replace('/^(...)(...)(...)(.*)$/', '$1/$2/$3/$4', str_pad($barcode, 13, '0', STR_PAD_LEFT));

        foreach ($images as $image) {
            $key = (string) ($image['key'] ?? '');

            if (! preg_match('/^(front|ingredients|nutrition|packaging)_([a-z]{2,3}(?:-[a-z0-9]+)*)$/', $key)) {
                continue;
            }

            $revision = $image['rev'] ?? null;

            if ($revision === null || ! ctype_digit((string) $revision)) {
                throw new RuntimeException("{$barcode}, images: missing or invalid revision for {$key}.");
            }

            $resolution = null;

            foreach (['400', '200', '100', 'full'] as $size) {
                if (isset($image['sizes'][$size])) {
                    $resolution = $size;
                    break;
                }
            }

            if ($resolution === null) {
                throw new RuntimeException("{$barcode}, images: no available size for {$key}.");
            }

            $filename = "{$key}.{$revision}.{$resolution}.jpg";
            $files[] = [
                'disk' => 'external',
                'path' => "https://images.openfoodfacts.org/images/products/{$folder}/{$filename}",
                'original_name' => $filename,
                'mime' => 'image/jpeg',
            ];
        }

        return $files;
    }

    /**
     * @return array<array-key, mixed>|null
     */
    private function structuredValue(string $value): ?array
    {
        if (trim($value) === '') {
            return null;
        }

        try {
            $decoded = json_decode($value, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $offset = 0;
            $decoded = $this->parseValue($value, $offset);
            $this->skipWhitespace($value, $offset);

            if ($offset !== strlen($value)) {
                throw new RuntimeException("Unexpected data at offset {$offset}.");
            }
        }

        if (! is_array($decoded)) {
            throw new RuntimeException('Expected an array or object.');
        }

        return $decoded;
    }

    /**
     * Parse DuckDB nested values, which may contain unquoted strings and NULL.
     */
    private function parseValue(string $value, int &$offset): mixed
    {
        $this->skipWhitespace($value, $offset);
        $character = $value[$offset] ?? '';

        if ($character === '[' || $character === '{') {
            $isObject = $character === '{';
            $closing = $isObject ? '}' : ']';
            $offset++;
            $result = [];
            $this->skipWhitespace($value, $offset);

            while (($value[$offset] ?? '') !== $closing) {
                if ($offset >= strlen($value)) {
                    throw new RuntimeException('Unclosed array or object.');
                }

                if ($isObject) {
                    $key = $this->parseKey($value, $offset);
                    $result[$key] = $this->parseValue($value, $offset);
                } else {
                    $result[] = $this->parseValue($value, $offset);
                }

                $this->skipWhitespace($value, $offset);

                if (($value[$offset] ?? '') === $closing) {
                    break;
                }

                if (($value[$offset] ?? '') !== ',') {
                    throw new RuntimeException("Expected comma at offset {$offset}.");
                }

                $offset++;
                $this->skipWhitespace($value, $offset);
            }

            $offset++;

            return $result;
        }

        if ($character === "'" || $character === '"') {
            return $this->parseQuotedString($value, $offset);
        }

        $start = $offset;

        while (isset($value[$offset]) && ! str_contains(',]}', $value[$offset])) {
            $offset++;
        }

        $token = trim(substr($value, $start, $offset - $start));

        return match (true) {
            $token === 'NULL', $token === 'null' => null,
            $token === 'true' => true,
            $token === 'false' => false,
            is_numeric($token) => $token + 0,
            default => $token,
        };
    }

    private function parseKey(string $value, int &$offset): string
    {
        $this->skipWhitespace($value, $offset);

        if (in_array($value[$offset] ?? '', ["'", '"'], true)) {
            $key = $this->parseQuotedString($value, $offset);
        } else {
            $start = $offset;

            while (isset($value[$offset]) && $value[$offset] !== ':') {
                $offset++;
            }

            $key = trim(substr($value, $start, $offset - $start));
        }

        $this->skipWhitespace($value, $offset);

        if (($value[$offset] ?? '') !== ':') {
            throw new RuntimeException("Expected colon at offset {$offset}.");
        }

        $offset++;

        return $key;
    }

    private function parseQuotedString(string $value, int &$offset): string
    {
        $quote = $value[$offset++];
        $result = '';

        while (isset($value[$offset])) {
            $character = $value[$offset++];

            if ($character === $quote) {
                return $result;
            }

            if ($character === '\\' && isset($value[$offset])) {
                $escaped = $value[$offset++];
                $result .= match ($escaped) {
                    $quote, '\\' => $escaped,
                    default => '\\'.$escaped,
                };
            } else {
                $result .= $character;
            }
        }

        throw new RuntimeException('Unclosed quoted string.');
    }

    private function skipWhitespace(string $value, int &$offset): void
    {
        while (isset($value[$offset]) && ctype_space($value[$offset])) {
            $offset++;
        }
    }
}
