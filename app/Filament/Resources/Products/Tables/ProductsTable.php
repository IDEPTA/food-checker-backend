<?php

namespace App\Filament\Resources\Products\Tables;

use App\Enums\Country;
use App\Enums\NovaGroup;
use App\Enums\NutriscoreGrade;
use App\Models\Catalog\Additive;
use App\Models\Catalog\Allergen;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\ImageEntry;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Indicator;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->paginated([15, 30, 100])
            ->defaultPaginationPageOption(20)
            ->columns([
                ImageColumn::make('files.path')
                    ->label('Изображение')
                    ->placeholder('отсутствует')
                    ->imageSize(64)
                    ->toggleable()
                    ->extraImgAttributes(['style' => 'object-fit: contain'])
                    ->limit(1)
                    ->action(
                        Action::make('viewImage')
                            ->modalHeading(fn (Product $record): string => $record->name ?? 'Изображение продукта')
                            ->schema([
                                ImageEntry::make('image')
                                    ->hiddenLabel()
                                    ->state(fn (Product $record): ?string => $record->files->first()?->path)
                                    ->disk(fn (Product $record): ?string => $record->files->first()?->disk === 'external'
                                        ? null
                                        : $record->files->first()?->disk)
                                    ->imageHeight('65vh')
                                    ->imageWidth('100%')
                                    ->extraImgAttributes(['style' => 'object-fit: contain'])
                                    ->alt(fn (Product $record): string => $record->name ?? 'Изображение продукта')
                                    ->placeholder('Изображение не добавлено'),
                            ])
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Закрыть'),
                    ),
                TextColumn::make('barcode')
                    ->label('Штрихкод')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('name')
                    ->label('Название')
                    ->wrap()
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('brands')
                    ->label('Бренды')
                    ->wrap()
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('quantity')
                    ->label('Количество в упаковке')
                    ->wrap()
                    ->extraAttributes(['style' => 'max-width: 14rem; overflow-wrap: anywhere'])
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('lang')
                    ->label('Язык')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ingredients_text')
                    ->label('Состав')
                    ->limit(100)
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('categories.name')
                    ->label('Категории')
                    ->listWithLineBreaks()
                    ->limitList(3)
                    ->expandableLimitedList()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('countries')
                    ->label('Страны продажи')
                    ->listWithLineBreaks()
                    ->limitList(3)
                    ->sortable()
                    ->searchable()
                    ->expandableLimitedList()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('allergens.name')
                    ->label('Аллергены')
                    ->searchable()
                    ->badge()
                    ->color('danger')
                    ->wrap()
                    ->extraAttributes(['style' => 'max-width: 18rem'])
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('allergenTraces.name')
                    ->label('Возможные следы аллергенов')
                    ->searchable()
                    ->badge()
                    ->color('warning')
                    ->wrap()
                    ->extraAttributes(['style' => 'max-width: 18rem'])
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('additives.name')
                    ->label('Пищевые добавки')
                    ->searchable()
                    ->badge()
                    ->color('primary')
                    ->wrap()
                    ->extraAttributes(['style' => 'max-width: 18rem'])
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('nutriments')
                    ->label('Пищевая ценность')
                    ->state(fn (Product $record): ?string => $record->nutriments === null
                        ? null
                        : json_encode($record->nutriments, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
                    ->limit(100)
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('nutrition_data_per')
                    ->label('Расчёт пищевой ценности на')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('serving_size')
                    ->label('Размер порции')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('nutriscore_grade')
                    ->label('Класс Nutri-Score')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('nutriscore_score')
                    ->label('Баллы Nutri-Score')
                    ->numeric(decimalPlaces: 0)
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('nova_group')
                    ->label('Группа NOVA')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('raw_data')
                    ->label('Исходные данные')
                    ->state(fn (Product $record): ?string => $record->raw_data === null
                        ? null
                        : json_encode($record->raw_data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
                    ->limit(100)
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('id')
                    ->label('Идентификатор')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Дата обновления')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('categories')
                    ->label('Категории')
                    ->relationship('categories', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload(),
                SelectFilter::make('allergens')
                    ->label('Аллергены')
                    ->relationship('allergens', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Allergen $record): string => "{$record->name} ({$record->source_tag})")
                    ->multiple()
                    ->searchable(['name', 'source_tag'])
                    ->preload(),
                SelectFilter::make('allergenTraces')
                    ->label('Возможные следы аллергенов')
                    ->relationship('allergenTraces', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Allergen $record): string => "{$record->name} ({$record->source_tag})")
                    ->multiple()
                    ->searchable(['name', 'source_tag'])
                    ->preload(),
                SelectFilter::make('additives')
                    ->label('Пищевые добавки')
                    ->relationship('additives', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Additive $record): string => "{$record->name} ({$record->source_tag})")
                    ->multiple()
                    ->searchable(['name', 'source_tag'])
                    ->preload(),
                SelectFilter::make('countries')
                    ->label('Страны продажи')
                    ->options(Country::class)
                    ->multiple()
                    ->searchable()
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['values'] ?? [])) {
                            return $query;
                        }

                        return $query->where(function (Builder $query) use ($data): void {
                            foreach ($data['values'] as $country) {
                                $query->orWhereJsonContains('countries', $country);
                            }
                        });
                    }),
                SelectFilter::make('nutriscore_grade')
                    ->label('Класс Nutri-Score')
                    ->options(NutriscoreGrade::class)
                    ->multiple(),
                SelectFilter::make('nova_group')
                    ->label('Группа NOVA')
                    ->options(NovaGroup::class)
                    ->multiple(),
                Filter::make('nutriscore_score')
                    ->label('Баллы Nutri-Score')
                    ->schema([
                        TextInput::make('from')
                            ->label('Баллы Nutri-Score от')
                            ->integer(),
                        TextInput::make('until')
                            ->label('Баллы Nutri-Score до')
                            ->integer()
                            ->gte('from'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                filled($data['from'] ?? null),
                                fn (Builder $query): Builder => $query->where('nutriscore_score', '>=', $data['from']),
                            )
                            ->when(
                                filled($data['until'] ?? null),
                                fn (Builder $query): Builder => $query->where('nutriscore_score', '<=', $data['until']),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if (filled($data['from'] ?? null)) {
                            $indicators[] = Indicator::make('Баллы Nutri-Score от '.$data['from'])
                                ->removeField('from');
                        }

                        if (filled($data['until'] ?? null)) {
                            $indicators[] = Indicator::make('Баллы Nutri-Score до '.$data['until'])
                                ->removeField('until');
                        }

                        return $indicators;
                    }),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    ViewAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
