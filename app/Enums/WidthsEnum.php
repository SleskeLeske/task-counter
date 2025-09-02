<?php

namespace App\Enums;

use App\Models\Component;
use App\Models\Structure;
use BenSampo\Enum\Enum;

final class WidthsEnum extends Enum
{

    const Quarter = 3;
    const Third = 4;
    const Half = 6;
    const TwoThirds = 8;
    const ThreeQuarters = 9;
    const Full = 12;


    public static function getDescription($value): string
    {
        return match ($value) {

            self::Quarter => '1/4',
            self::Third => '1/3',
            self::Half => '1/2',
            self::TwoThirds => '2/3',
            self::ThreeQuarters => '3/4',
            self::Full => 'Full',
            // Add more cases as needed
            default => 'Full',
        };
    }

    public static function toArrayWithDescriptions()
    {
        return [
            self::Quarter => self::getDescription(self::Quarter),
            self::Third => self::getDescription(self::Third),
            self::Half => self::getDescription(self::Half),
            self::TwoThirds => self::getDescription(self::TwoThirds),
            self::ThreeQuarters => self::getDescription(self::ThreeQuarters),
            self::Full => self::getDescription(self::Full),
        ];
    }
}
