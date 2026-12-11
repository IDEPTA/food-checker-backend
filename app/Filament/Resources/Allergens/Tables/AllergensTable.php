<?php

namespace App\Filament\Resources\Allergens\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AllergensTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('source_tag')
                    ->label('Тег источника')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('description')
                    ->label('Описание')
                    ->placeholder('Не указано')
                    ->limit(100)
                    ->wrap()
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                TernaryFilter::make('has_description')
                    ->label('Описание')
                    ->placeholder('Все записи')
                    ->trueLabel('С описанием')
                    ->falseLabel('Без описания')
                    ->queries(
                        true: fn (Builder $query): Builder => $query->whereNotNull('description')->where('description', '!=', ''),
                        false: fn (Builder $query): Builder => $query->where(fn (Builder $query): Builder => $query->whereNull('description')->orWhere('description', '')),
                        blank: fn (Builder $query): Builder => $query,
                    ),
                TernaryFilter::make('has_products')
                    ->label('В составе продуктов')
                    ->placeholder('Все записи')
                    ->trueLabel('Есть продукты')
                    ->falseLabel('Нет продуктов')
                    ->queries(
                        true: fn (Builder $query): Builder => $query->whereHas('products'),
                        false: fn (Builder $query): Builder => $query->whereDoesntHave('products'),
                        blank: fn (Builder $query): Builder => $query,
                    ),
                TernaryFilter::make('has_trace_products')
                    ->label('Возможные следы в продуктах')
                    ->placeholder('Все записи')
                    ->trueLabel('Есть продукты')
                    ->falseLabel('Нет продуктов')
                    ->queries(
                        true: fn (Builder $query): Builder => $query->whereHas('traceProducts'),
                        false: fn (Builder $query): Builder => $query->whereDoesntHave('traceProducts'),
                        blank: fn (Builder $query): Builder => $query,
                    ),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
