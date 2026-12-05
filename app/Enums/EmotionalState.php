<?php

namespace App\Enums;

enum EmotionalState: string
{
    case TENANG = 'Tenang';
    case CEMAS = 'Cemas';
    case SERAKAH = 'Serakah';
    case FOMO = 'FOMO';

    public static function values(): array
    {
        return array_map(static fn (self $case) => $case->value, self::cases());
    }
}
