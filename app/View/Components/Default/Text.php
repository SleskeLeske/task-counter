<?php

namespace App\View\Components\Default;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Text extends Component
{
    public string $text;
    public string $image;
    public $variables;
    public $entries;
    public function __construct($data)
    {
        dd($data);
        /* $this->entries = get_builder_entries($data['test_entry']); */
        $this->text = $data['text'] ?? '';
        $this->image = $data['image'] ?? '';
        $this->variables = $data;
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.default.text');
    }
}
