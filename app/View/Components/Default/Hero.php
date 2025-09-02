<?php

namespace App\View\Components\Default;

use App\Digisol\DigisolComponent;
use App\Models\Component as ModelsComponent;
use App\Models\ComponentVariant;
use App\Models\Theme;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Hero extends DigisolComponent
{

    public $componentData;
    public null|Theme $theme;
    public null|ComponentVariant $variant = null;
    public ModelsComponent $component;

    public function __construct($data, $modelComponent)
    {

        $this->component = $modelComponent;
        $this->theme = $data['theme_id'] ? Theme::find($data['theme_id']) : null;

        if (isset($data['variant'])) {
            $this->variant = ComponentVariant::find($data['variant']);
        }

        if (!$this->component) {
            throw new \Exception('Component not found');
        }

        $this->componentData = $data;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return parent::resolveComponentView($this->variant, $this->theme);
    }
}
