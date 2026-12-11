<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Enums\Country;
use App\Enums\NovaGroup;
use App\Enums\NutriscoreGrade;
use App\Models\Catalog\Additive;
use App\Models\Catalog\Allergen;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Основная информация')
                    ->schema([
                        TextInput::make('name')
                            ->label('Название')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('barcode')
                            ->label('Штрихкод')
                            ->required()
                            ->maxLength(64)
                            ->unique(ignoreRecord: true),
                        TextInput::make('brands')
                            ->label('Бренды')
                            ->maxLength(255),
                        TextInput::make('quantity')
                            ->label('Количество в упаковке')
                            ->placeholder('Например, 200 г')
                            ->maxLength(255),
                        TextInput::make('lang')
                            ->label('Язык карточки')
                            ->placeholder('ru')
                            ->maxLength(32),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Категории и страны продажи')
                    ->schema([
                        Select::make('categories')
                            ->label('Категории')
                            ->relationship('categories', 'name')
                            ->multiple()
                            ->searchable(),
                        Select::make('countries')
                            ->label('Страны продажи')
                            ->options(Country::class)
                            ->multiple()
                            ->searchable(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Состав и аллергены')
                    ->schema([
                        Textarea::make('ingredients_text')
                            ->label('Состав')
                            ->rows(4)
                            ->columnSpanFull(),
                        Select::make('allergens')
                            ->label('Аллергены')
                            ->relationship('allergens', 'name')
                            ->getOptionLabelFromRecordUsing(fn (Allergen $record): string => "{$record->name} ({$record->source_tag})")
                            ->multiple()
                            ->searchable(['name', 'source_tag'])
                            ->preload(),
                        Select::make('allergenTraces')
                            ->label('Возможные следы аллергенов')
                            ->relationship('allergenTraces', 'name')
                            ->getOptionLabelFromRecordUsing(fn (Allergen $record): string => "{$record->name} ({$record->source_tag})")
                            ->multiple()
                            ->searchable(['name', 'source_tag'])
                            ->preload(),
                        Select::make('additives')
                            ->label('Пищевые добавки')
                            ->relationship('additives', 'name')
                            ->getOptionLabelFromRecordUsing(fn (Additive $record): string => "{$record->name} ({$record->source_tag})")
                            ->multiple()
                            ->searchable(['name', 'source_tag'])
                            ->preload()
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Пищевая ценность')
                    ->schema([
                        Select::make('nutrition_data_per')
                            ->label('Расчёт пищевой ценности на')
                            ->options([
                                '100g' => '100 г / 100 мл',
                                'serving' => 'Порцию',
                            ]),
                        TextInput::make('serving_size')
                            ->label('Размер порции')
                            ->placeholder('Например, 30 г')
                            ->maxLength(255),
                        Repeater::make('nutriments')
                            ->label('Показатели пищевой ценности')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Показатель')
                                    ->placeholder('Например, proteins')
                                    ->required()
                                    ->distinct()
                                    ->columnSpan(2),
                                TextInput::make('unit')
                                    ->label('Единица измерения')
                                    ->placeholder('г, мг, ккал'),
                                self::nutrientInput('value', 'Исходное значение'),
                                self::nutrientInput('100g', 'На 100 г / 100 мл'),
                                self::nutrientInput('serving', 'На порцию'),
                                Section::make('После приготовления')
                                    ->schema([
                                        self::nutrientInput('prepared_value', 'Исходное значение'),
                                        self::nutrientInput('prepared_100g', 'На 100 г / 100 мл'),
                                        self::nutrientInput('prepared_serving', 'На порцию'),
                                        TextInput::make('prepared_unit')
                                            ->label('Единица измерения'),
                                    ])
                                    ->columns(2)
                                    ->collapsed()
                                    ->columnSpanFull(),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->itemLabel(fn (array $state): string => $state['name'] ?? 'Новый показатель')
                            ->addActionLabel('Добавить показатель')
                            ->collapsible()
                            ->collapsed()
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Классификация')
                    ->schema([
                        Select::make('nova_group')
                            ->label('Группа NOVA')
                            ->options(NovaGroup::class)
                            ->enum(NovaGroup::class),
                        Select::make('nutriscore_grade')
                            ->label('Класс Nutri-Score')
                            ->options(NutriscoreGrade::class)
                            ->enum(NutriscoreGrade::class),
                        TextInput::make('nutriscore_score')
                            ->label('Баллы Nutri-Score')
                            ->integer()
                            ->minValue(-32768)
                            ->maxValue(32767),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Section::make('Исходные данные импорта')
                    ->schema([
                        Repeater::make('raw_data')
                            ->label('Поля источника')
                            ->schema([
                                TextInput::make('key')
                                    ->label('Название поля')
                                    ->required()
                                    ->distinct(),
                                Textarea::make('value')
                                    ->label('Значение')
                                    ->rows(3)
                                    ->dehydrateStateUsing(fn (?string $state): string => $state ?? ''),
                            ])
                            ->afterStateHydrated(function (Repeater $component, ?array $state): void {
                                $items = [];

                                foreach ($state ?? [] as $key => $value) {
                                    $items[] = ['key' => (string) $key, 'value' => $value];
                                }

                                $component->rawState($items);
                                $component->hydrateItems();
                            })
                            ->mutateDehydratedStateUsing(fn (?array $state): array => collect($state ?? [])
                                ->mapWithKeys(fn (array $item): array => [$item['key'] => $item['value']])
                                ->all())
                            ->defaultItems(0)
                            ->itemLabel(fn (array $state): string => $state['key'] ?? 'Новое поле')
                            ->addActionLabel('Добавить поле')
                            ->reorderable(false)
                            ->collapsible()
                            ->collapsed(),
                    ])
                    ->collapsed()
                    ->columnSpanFull(),
            ]);
    }

    private static function nutrientInput(string $name, string $label): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->numeric();
    }
}
