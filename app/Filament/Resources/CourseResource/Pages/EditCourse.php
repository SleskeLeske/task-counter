<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Resources\CourseResource;
use App\Livewire\CourseQuestionTab;
use Filament\Actions;
use Filament\Forms\Components\Livewire;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;

class EditCourse extends EditRecord
{
    protected static string $resource = CourseResource::class;

    public function getHeading(): string
    {
        return 'Rediger kurs: ' . $this->getRecord()->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Tabs::make('Tabs')->tabs([
                Tab::make('Spørsmål')->schema([
                    Livewire::make(
                        CourseQuestionTab::class,
                        ['course' => $this->getRecord()]
                    )
                        ->columnSpanFull()->key('course-question-tab'),
                ]),
                Tab::make('Kursinfo')->schema([]),
                Tab::make('Annet')->schema([]),
            ])->columnSpanFull()
        ]);
    }
}
