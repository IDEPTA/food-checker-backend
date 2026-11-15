<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CatalogStatsWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Каталог';

    protected ?string $description = 'Количество записей и пополнение за сутки';

    protected int | array | null $columns = 2;

    protected function getStats(): array
    {
        $since = now()->subDay();
        $totalProducts = Product::count();
        $newProductsCount = Product::where('created_at', '>=', $since)->count();
        $totalCategories = Category::count();
        $newCategoriesCount = Category::where('created_at', '>=', $since)->count();

        $productsDescription = 'За последние сутки новых продуктов нет';

        if ($newProductsCount > 0) {
            $productsDescription = '+ ' . $newProductsCount . ' за последние сутки';
        }

        $categoriesDescription = 'За последние сутки новых категорий нет';

        if ($newCategoriesCount > 0) {
            $categoriesDescription = '+ ' . $newCategoriesCount . ' за последние сутки';
        }

        return [
            Stat::make('Всего продуктов', number_format($totalProducts, 0, ',', ' '))
                ->description($productsDescription)
                ->descriptionIcon($newProductsCount > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-minus')
                ->color($newProductsCount > 0 ? 'success' : 'gray'),

            Stat::make('Всего категорий', number_format($totalCategories, 0, ',', ' '))
                ->description($categoriesDescription)
                ->descriptionIcon($newCategoriesCount > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-minus')
                ->color($newCategoriesCount > 0 ? 'success' : 'gray'),
        ];
    }
}
