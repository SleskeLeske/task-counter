<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

final class UniversalType extends Enum
{
    const MENU = 'menu'; // Used for menu items
    const LIST = 'list';
    const KEYVALUE = 'key-value';
    const IMAGE = 'image';
    const GALLERY = 'gallery';
    const FILE = 'file';
    const VIDEO = 'video';
    const AUDIO = 'audio';
    const LINK = 'link';
    const EXTERNAL_LINK = 'external-link'; // For links to external resources
    const INTERNAL_LINK = 'internal-link'; // For links to internal resources
    const REDIRECT = 'redirect'; // For items that redirect to another page
    const BUTTON = 'button'; // For buttons that perform actions
    const BUTTON_GROUP = 'button-group'; // For groups of buttons
    const TEXT = 'text';
    const HTML = 'html';
    const JSON = 'json';
    const ENTRY = 'entry';
    const ENTRIES = 'entries';
    const FORM = 'form';
    const TABLE = 'table';
    const CUSTOM = 'custom'; // For custom types that don't fit into the above categories

    public static function linkTypes()
    {
        return [
            self::EXTERNAL_LINK => 'External Link',
            self::INTERNAL_LINK => 'Internal Link',
            self::REDIRECT => 'Redirect',
            self::ENTRY => 'Entry',
            self::ENTRIES => 'Entries',
        ];
    }
}
