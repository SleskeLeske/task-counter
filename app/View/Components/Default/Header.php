<?php

namespace App\View\Components\Default;

use App\Models\Page;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Header extends Component
{

    public $pages;

    public function __construct()
    {
        $this->pages = Page::where('is_active', 1)->get();
    }

    public function render(): View|Closure|string
    {
        return view('components.default.header');
    }
}
