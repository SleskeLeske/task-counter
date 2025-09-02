<?php

namespace App\Filament\Resources\AdminInfoResource\Pages;

use App\Filament\Resources\AdminInfoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdminInfo extends EditRecord
{
    protected static string $resource = AdminInfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
