<?php

namespace App\Filament\Resources\Products\Pages;

use App\Enums\NutriscoreGrade;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Catalog\Additive;
use App\Models\Catalog\Allergen;
use App\Models\Product;
use App\Models\Shared\File;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Collection;

class ViewProduct extends ViewRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Основная информация')
                    ->schema([

                        TextEntry::make('name')
                            ->label('Название')
                            ->weight(FontWeight::Bold)
                            ->placeholder('Не указано')
                            ->columnSpanFull(),
                        TextEntry::make('barcode')
                            ->label('Штрихкод')
                            ->weight(FontWeight::Bold)
                            ->copyable(),
                        TextEntry::make('brands')
                            ->label('Бренды')
                            ->placeholder('Не указаны'),
                        TextEntry::make('quantity')
                            ->label('Количество в упаковке')
                            ->placeholder('Не указано'),
                        TextEntry::make('lang')
                            ->label('Язык карточки')
                            ->placeholder('Не указан'),
                        TextEntry::make('categories.name')
                            ->label('Категории')
                            ->badge()
                            ->placeholder('Не указаны'),
                        TextEntry::make('countries')
                            ->label('Страны продажи')
                            ->badge()
                            ->placeholder('Нет данных'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Изображения')
                    ->schema([
                        RepeatableEntry::make('files')
                            ->hiddenLabel()
                            ->state(fn (Product $record): Collection => $record->files
                                ->filter(fn (File $file): bool => str_starts_with($file->mime ?? '', 'image/'))
                                ->values())
                            ->placeholder('Изображения не добавлены')
                            ->schema([
                                ImageEntry::make('path')
                                    ->hiddenLabel()
                                    ->disk(fn (File $record): ?string => $record->disk === 'external' ? null : $record->disk)
                                    ->imageHeight(220)
                                    ->imageWidth('100%')
                                    ->extraImgAttributes(['style' => 'object-fit: contain', 'loading' => 'lazy'])
                                    ->alt(fn (File $record): string => $record->getDisplayName())
                                    ->url(fn (ImageEntry $component): ?string => $component->getImageUrl($component->getState()))
                                    ->openUrlInNewTab(),
                                TextEntry::make('original_name')
                                    ->hiddenLabel()
                                    ->state(fn (File $record): string => $record->getDisplayName())
                                    ->wrap(),
                            ])
                            ->grid(['md' => 2, 'xl' => 3]),
                    ])
                    ->columnSpanFull(),
                Section::make('Состав и аллергены')
                    ->schema([
                        TextEntry::make('ingredients_text')
                            ->label('Состав')
                            ->placeholder('Нет данных')
                            ->columnSpanFull(),
                        self::catalogEntry('allergens', 'Аллергены', 'danger'),
                        self::catalogEntry('allergenTraces', 'Возможные следы аллергенов', 'warning'),
                        self::catalogEntry('additives', 'Пищевые добавки', 'primary'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Пищевая ценность')
                    ->schema([
                        TextEntry::make('nutrition_data_per')
                            ->label('Расчёт пищевой ценности на')
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                '100g' => '100 г / 100 мл',
                                'serving' => 'Порцию',
                                default => $state,
                            })
                            ->placeholder('Не указано'),
                        TextEntry::make('serving_size')
                            ->label('Размер порции')
                            ->placeholder('Не указан'),
                        KeyValueEntry::make('nutriments_source')
                            ->label('Показатели пищевой ценности')
                            ->state(fn (Product $record): ?array => array_is_list($record->nutriments ?? []) ? null : $record->nutriments)
                            ->visible(fn (Product $record): bool => filled($record->nutriments) && ! array_is_list($record->nutriments))
                            ->keyLabel('Показатель')
                            ->valueLabel('Значение')
                            ->columnSpanFull(),
                        RepeatableEntry::make('nutriments')
                            ->label('Показатели пищевой ценности')
                            ->state(fn (Product $record): ?array => array_is_list($record->nutriments ?? []) ? $record->nutriments : null)
                            ->placeholder('Нет данных')
                            ->visible(fn (Product $record): bool => array_is_list($record->nutriments ?? []))
                            ->schema([
                                TextEntry::make('name')->label('Показатель')->weight(FontWeight::Bold),
                                TextEntry::make('unit')->label('Единица измерения')->placeholder('—'),
                                TextEntry::make('value')->label('Исходное значение')->placeholder('—'),
                                TextEntry::make('100g')->label('На 100 г / 100 мл')->placeholder('—'),
                                TextEntry::make('serving')->label('На порцию')->placeholder('—'),
                                Section::make('После приготовления')
                                    ->schema([
                                        TextEntry::make('prepared_value')->label('Исходное значение')->placeholder('—'),
                                        TextEntry::make('prepared_unit')->label('Единица измерения')->placeholder('—'),
                                        TextEntry::make('prepared_100g')->label('На 100 г / 100 мл')->placeholder('—'),
                                        TextEntry::make('prepared_serving')->label('На порцию')->placeholder('—'),
                                    ])
                                    ->columns(2)
                                    ->collapsed()
                                    ->columnSpanFull(),
                            ])
                            ->columns(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Классификация')
                    ->schema([
                        TextEntry::make('nutriscore_grade')
                            ->label('Класс Nutri-Score')
                            ->badge()
                            ->color(fn (?NutriscoreGrade $state): string => match ($state) {
                                NutriscoreGrade::A, NutriscoreGrade::B => 'success',
                                NutriscoreGrade::C => 'warning',
                                NutriscoreGrade::D, NutriscoreGrade::E => 'danger',
                                default => 'gray',
                            })
                            ->placeholder('Нет данных'),
                        TextEntry::make('nutriscore_score')
                            ->label('Баллы Nutri-Score')
                            ->placeholder('Нет данных'),
                        TextEntry::make('nova_group')
                            ->label('Группа NOVA')
                            ->badge()
                            ->placeholder('Нет данных'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Section::make('Исходные данные импорта')
                    ->schema([
                        KeyValueEntry::make('raw_data')
                            ->label('Поля источника')
                            ->keyLabel('Название поля')
                            ->valueLabel('Значение')
                            ->placeholder('Нет данных'),
                    ])
                    ->collapsed()
                    ->columnSpanFull(),
                Section::make('Служебная информация')
                    ->schema([
                        TextEntry::make('id')->label('Идентификатор')->copyable(),
                        TextEntry::make('created_at')->label('Дата создания')->dateTime('d.m.Y H:i')->placeholder('Нет данных'),
                        TextEntry::make('updated_at')->label('Дата обновления')->dateTime('d.m.Y H:i')->placeholder('Нет данных'),
                    ])
                    ->columns(3)
                    ->collapsed()
                    ->columnSpanFull(),
            ]);
    }

    private static function catalogEntry(string $relationship, string $label, string $color): RepeatableEntry
    {
        return RepeatableEntry::make($relationship)
            ->label($label)
            ->schema([
                Section::make(fn (Allergen|Additive $record): string => $record->name)
                    ->icon('heroicon-o-information-circle')
                    ->iconColor($color)
                    ->schema([
                        TextEntry::make('description')
                            ->hiddenLabel()
                            ->placeholder('Описание не указано'),
                    ])
                    ->compact()
                    ->collapsed(),
            ])
            ->contained(false)
            ->grid(['sm' => 2, 'xl' => 3])
            ->placeholder('Нет данных')
            ->columnSpanFull();
    }
}
