<?php

namespace App\View\Components\Default;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TestMasthead extends Component
{
    public $componentData;

    public function __construct($data)
    {
        $this->componentData = $data;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {

        return view('components.default.test_masthead');
    }
}
