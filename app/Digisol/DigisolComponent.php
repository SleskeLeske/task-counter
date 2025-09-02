<?php

namespace App\Digisol;

use Illuminate\View\Component;

abstract class DigisolComponent extends Component
{
    public static function resolveComponentView($variant = null, $theme = null)
    {
        if ($variant) {

            return view('components.' . $theme->folderNameSnake . '.' . $variant->file_name);
        }
        return view('components.' . $theme->folderNameSnake . '.' . 'hero');
    }
}
