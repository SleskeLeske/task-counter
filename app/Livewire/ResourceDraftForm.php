<?php

namespace App\Livewire;

use App\Filament\Helpers\DigisolForms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Livewire\Component;
use Illuminate\Database\Eloquent\Model;

class ResourceDraftForm extends Component implements HasForms
{
    use InteractsWithForms;

    public Model $record;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form->schema(

            DigisolForms::getDraftsForm()

        )->statePath('data');
    }

    public function render()
    {
        return view('livewire.resource-draft-form');
    }
}
