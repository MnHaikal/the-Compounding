<?php

namespace App\Enums;

enum BurdenCategory: int
{
    case SINGLE = 0;
    case MARRIED_WITH_CHILDREN = 1;
    case SANDWICH_GENERATION = 2;

    public function label(): string
    {
        return match ($this) {
            self::SINGLE => 'Lajang (Tanpa Tanggungan)',
            self::MARRIED_WITH_CHILDREN => 'Menikah dengan Anak',
            self::SANDWICH_GENERATION => 'Sandwich Generation (Anak & Orang Tua)',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::SINGLE => 'Lajang',
            self::MARRIED_WITH_CHILDREN => 'Berkeluarga',
            self::SANDWICH_GENERATION => 'Sandwich Gen',
        };
    }
}
