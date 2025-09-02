<?php

namespace App\Livewire;

use App\Facades\Cart;
use Livewire\Component;

class CartIndex extends Component
{
    public function render()
    {
        return view(
            'livewire.cart-index',
            ['cart' => Cart::get()]
        );
    }
}
