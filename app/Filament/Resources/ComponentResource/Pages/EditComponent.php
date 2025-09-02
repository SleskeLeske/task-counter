<?php

namespace App\Filament\Resources\ComponentResource\Pages;

use Illuminate\Support\Str;
use App\Filament\Resources\ComponentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditComponent extends EditRecord
{
    protected static string $resource = ComponentResource::class;

    public function getTitle(): string
    {
        return 'Rediger ' . $this->record->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->before(function ($record) {
                $controllerPath = $record->componentControllerPath . ucfirst(Str::camel($record->file_name)) . '.php';
                $viewPath = $record->componentViewPath . $record->file_name . '.blade.php';

                unlinkFile($controllerPath);
                unlinkFile($viewPath);
            }),
        ];
    }
}
