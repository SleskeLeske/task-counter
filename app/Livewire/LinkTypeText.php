<?php

namespace App\Livewire;

use Livewire\Component;

class LinkTypeText extends Component
{
    /*TODO: Finish component and add to forms */
    public $url;
    public $type;

    public function render()
    {
        return view('livewire.link-type-text');
    }
}
