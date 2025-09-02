<?php

namespace App\View\Components\Default;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TextAndImage extends Component
{
    public string $text;
    public string $image;
    public function __construct($variables)
    {
        $this->text = $variables['text'] ?? '';
        $this->image = $variables['image'] ?? '';
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.text-and-image');
    }
}
