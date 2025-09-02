<?php

namespace App\Filament\Resources\UniversalResource\Pages;

use App\Filament\Resources\UniversalResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUniversal extends EditRecord
{
    protected static string $resource = UniversalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
