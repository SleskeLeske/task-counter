<?php

namespace App\Enums;

use App\Models\Component;
use App\Models\Structure;
use BenSampo\Enum\Enum;

final class FieldableTypesEnum extends Enum
{

    const Structure = Structure::class;
    const Component = Component::class;

    public static function getDescription($value): string
    {
        return match ($value) {
            self::Structure => 'Structure',
            self::Component => 'Component',
            // Add more cases as needed
            default => parent::getDescription($value),
        };
    }
}
