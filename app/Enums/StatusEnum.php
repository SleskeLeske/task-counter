<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

final class StatusEnum extends Enum
{

    const Active = 0;
    const Published = 1;
    const Inactive = 2;
    const Draft = 3;
    const Pending = 4;
    const Suspended = 5;
    const Deleted = 6;

    public static function getDescription($value): string
    {
        return match ($value) {
            self::Active => 'Aktiv',
            self::Published => 'Published',
            self::Inactive => 'Inactive',
            self::Draft => 'Draft',
            self::Pending => 'Pending',
            self::Suspended => 'Suspended',
            self::Deleted => 'Deleted',
            // Add more cases as needed
            default => parent::getDescription($value),
        };
    }
}
