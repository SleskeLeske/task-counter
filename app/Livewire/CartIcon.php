<?php

namespace App\Livewire;

use App\Facades\Cart;
use Livewire\Component;

class CartIcon extends Component
{
    protected $listeners = ['cartUpdated' => 'refreshCart'];

    public function render()
    {
        return view('livewire.cart-icon', [
            'cart' => Cart::get()
        ]);
    }

    public function refreshCart()
    {
        $this->dispatch('refresh');
    }
}
