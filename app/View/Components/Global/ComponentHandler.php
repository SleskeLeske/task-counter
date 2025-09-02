<?php

namespace App\View\Components\Global;

use App\Models\Page;
use App\Models\Theme;
use App\Models\Component as ModelComponent;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ComponentHandler extends Component
{

    public $component;
    public $theme;
    public $variables;

    public $filename;

    public $page;

    public ModelComponent $modelComponent;

    public function __construct($component, $page)
    {
        $this->modelComponent = Page::find($page)->theme->components->where('name', $component['type'])->first();

        $this->component = $component;

        $this->variables = $component['data'];

        $this->filename = $this->variables['file_name'];

        $this->page = $page;

        $this->theme = Theme::find($this->variables['theme_id']) ?? Theme::find(Theme::DEFAULT_THEME_ID);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.global.component-handler');
    }
}
