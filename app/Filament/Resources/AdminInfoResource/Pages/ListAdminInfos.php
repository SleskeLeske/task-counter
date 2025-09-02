<?php

namespace App\Filament\Resources\AdminInfoResource\Pages;

use App\Filament\Resources\AdminInfoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminInfos extends ListRecords
{
    protected static string $resource = AdminInfoResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
