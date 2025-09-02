<?php

namespace App\Livewire;

use App\Enums\UniversalType;
use App\Models\Page;
use App\Models\UniversalItem;
use Livewire\Component;

class UniversalItemModal extends Component
{
    public null|UniversalItem $universalItem;
    public $universalItemName;
    public $universalItemDescription;
    public $universalItemLink;
    public $universalItemTarget;
    public $universalItemLinkTypes;
    public $universalItemType;

    protected $listeners = [
        'updateTable' => '$refresh',
    ];

    public function mount($universalItem)
    {
        $this->universalItem = $universalItem;
        $this->universalItemName = $universalItem->name ?? '';
        $this->universalItemDescription = $universalItem->description ?? '';
        $this->universalItemLink = $universalItem->link ?? '';
        $this->universalItemTarget = $universalItem->target ?? '_self';
        $this->universalItemLinkTypes = UniversalType::linkTypes();
        $this->universalItemType = $universalItem->type ?? UniversalType::EXTERNAL_LINK; // Default to MENU type if not set
    }

    public function createUniversalItem()
    {
        /*TODO: Error management*/
        // Validate the universal item data
        $this->validate([
            'universalItemName' => 'required|string|max:255',
            'universalItemDescription' => 'nullable|string|max:1000',
            'universalItemLink' => 'nullable',
        ]);

        // Create a new universal item or update the existing one
        $universalItem = $this->universalItem ?: new \App\Models\UniversalItem();
        $universalItem->name = $this->universalItemName;
        $universalItem->description = $this->universalItemDescription;
        /*TODO: Add validation for link based on type */
        /* TODO: Ensure unique urls */
        $universalItem->link = $this->universalItemLink;
        $universalItem->target = $this->universalItemTarget;
        $universalItem->user_id  = auth()->id(); // Set the user ID to the currently authenticated user


        // Save the universal item
        $this->universalItem->save();

        $universalModalId = 'univeral-item-modal-' . $this->universalItem->id;
        $this->dispatch('close-modal', id: $universalModalId);
        $this->dispatch('saved');
    }

    public function getInternalLinks()
    {
        return Page::all()->pluck('name', 'slug');
    }

    public function render()
    {
        return view('livewire.universal-item-modal');
    }
}
