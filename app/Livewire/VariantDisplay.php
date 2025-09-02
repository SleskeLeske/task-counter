<?php

namespace App\Livewire;

use Livewire\Component;

class VariantDisplay extends Component
{

    public $variant;
    public function mount($variant): void
    {
        $this->variant = $variant;
    }

    public function render()
    {
        return view('livewire.variant-display');
    }
}
