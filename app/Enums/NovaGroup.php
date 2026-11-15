<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum NovaGroup: int implements HasLabel
{
    case Unprocessed = 1;
    case CulinaryIngredients = 2;
    case Processed = 3;
    case UltraProcessed = 4;

    public function getLabel(): string
    {
        return match ($this) {
            self::Unprocessed => 'Необработанные или минимально обработанные продукты',
            self::CulinaryIngredients => 'Кулинарные ингредиенты',
            self::Processed => 'Обработанные продукты',
            self::UltraProcessed => 'Ультрапереработанные продукты',
        };
    }
}
