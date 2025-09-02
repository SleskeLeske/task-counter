<?php

namespace App\Filament\Resources\ComponentResource\Pages;

use App\Filament\Resources\ComponentResource;
use App\Models\Stub;
use App\Models\User;
use Binafy\LaravelStub\Facades\LaravelStub;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CreateComponent extends CreateRecord
{
    protected static string $resource = ComponentResource::class;


    protected function afterCreate(): void
    {

        $controllerPath = $this->record->componentControllerPath;
        $viewPath = $this->record->componentViewPath;

        try {
            /*
             * Create the component view
             */
            LaravelStub::from(Stub::STUB_PATH . 'component.stub')
                ->to($viewPath)
                ->name($this->record->file_name)
                ->ext('blade.php')
                ->replaces([])
                ->generateForce();
            /*
             * Create the component controller
             */
            LaravelStub::from(Stub::STUB_PATH . 'component_controller.stub')
                ->to($controllerPath)
                ->name(ucfirst(Str::camel($this->record->file_name)))
                ->ext('php')
                ->replaces([
                    'TEMPLATE_NAMESPACE' => $this->record->theme->folderNameCamel,
                    'COMPONENT_NAME' => ucfirst(Str::camel($this->record->file_name)),
                    'COMPONENT_TEMPLATE' => $this->record->theme->folderNameSnake,
                    'COMPONENT_FILENAME' => $this->record->file_name,
                ])
                ->generateForce();
        } catch (\Exception $e) {
            dd($e);
        }

        Notification::make()
            ->title('Component Created')
            ->body('The component has been created successfully.')
            ->success()
            ->send();
    }
}
