<?php

namespace App\Filament\Resources\UniversalResource\Pages;

use Filament\Actions\Action;
use App\Filament\Resources\UniversalResource;
use App\Filament\Resources\UniversalResource\Widgets\UniversalsEditor;
use Filament\Resources\Pages\Page;
use Filament\Support\Colors\Color;

class UniversalsManager extends Page
{
    protected static string $resource = UniversalResource::class;

    protected static string $view = 'filament.resources.universal-resource.pages.universals-manager';



    protected function getHeaderActions(): array
    {
        return [
            Action::make('save changes'),
            Action::make('clear all')
                ->requiresConfirmation()
                ->color(Color::Red)
                ->action(fn() => $this->record->delete()),
        ];
    }

    public function getHeaderWidgets(): array
    {
        return [
            UniversalsEditor::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int | array
    {
        return 1;
    }
}
