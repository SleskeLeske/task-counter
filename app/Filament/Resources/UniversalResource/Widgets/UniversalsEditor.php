<?php

namespace App\Filament\Resources\UniversalResource\Widgets;

use App\Enums\UniversalType;
use App\Models\Universal;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;
use Livewire\Attributes\Url;

class UniversalsEditor extends Widget
{

    protected static string $view = 'filament.resources.universal-resource.widgets.universals-editor';

    protected $listeners = ['universalItemUpdated' => 'closeUniveralItemModal'];

    protected $queryString = ['search'];

    protected static bool $isLazy = false;

    public $universalItemName;

    #[Url(except: '')]

    public $selectedUniversalId = null;

    public $selectedUniversal;

    public $name = '';

    public $universalType = UniversalType::MENU;

    public function moveItem($ids)
    {
        //set sort_order property on universalItems based on id order
        $universalItems = Universal::find($this->selectedUniversalId)->items()->get();
        $sortOrder = 0;

        //get original order
        $originalOrder = $universalItems->pluck('id')->toArray();
        //check if the order is the same as the original order




        foreach ($ids as $id) {
            $item = $universalItems->where('id', $id)->first();
            if ($item) {
                $item->sort_order = $sortOrder++;
                $item->save();
            }
        }


        Notification::make()
            ->title('Order updated successfully')
            ->success()
            ->send();
    }

    public function updateUniversalItem($id)
    {
        dd($this->universalItemName);
    }

    public function getSelectedUniversal()
    {
        return Universal::find($this->selectedUniversalId);
    }

    public function updateItemOrder() {}

    public function getUniversalTypes(): array
    {
        return UniversalType::asArray();
    }

    public function mount()
    {

        $this->selectedUniversalId = $this->selectedUniversalId ?? Universal::first()?->id;
        $this->selectedUniversal = $this->getSelectedUniversal();
    }

    public function updating($property, $value)
    {
        if ($property === 'selectedUniversalId') {
            $this->selectedUniversal = Universal::find($value);
            $this->js('window.location.reload()');
        }
    }


    public function getUniversals()
    {
        return Universal::all();
    }

    public function createUniversal()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'universalType' => 'required|in:' . implode(',', UniversalType::asArray()),
        ]);

        $universal = auth()->user()->universals()->create([
            'name' => $this->name,
            'type' => $this->universalType,
        ]);

        $this->selectedUniversalId = Universal::first()->id = $universal->id;
        $this->selectedUniversal = $this->getSelectedUniversal();

        // Reset the input fields
        $this->name = '';
        $this->universalType = UniversalType::MENU;

        $this->dispatch('close-modal', id: "createUniversalModal");

        Notification::make()
            ->title('Saved successfully')
            ->success()
            ->send();
    }
}
