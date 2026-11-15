<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum NutriscoreGrade: string implements HasLabel
{
    case A = 'a';
    case B = 'b';
    case C = 'c';
    case D = 'd';
    case E = 'e';
    case Unknown = 'unknown';
    case NotApplicable = 'not-applicable';

    public function getLabel(): string
    {
        return match ($this) {
            self::A => 'A',
            self::B => 'B',
            self::C => 'C',
            self::D => 'D',
            self::E => 'E',
            self::Unknown => 'Неизвестно',
            self::NotApplicable => 'Не применимо',
        };
    }
}
