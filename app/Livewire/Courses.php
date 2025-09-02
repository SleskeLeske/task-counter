<?php

namespace App\Livewire;

use App\Facades\Cart;
use App\Models\Course\Course;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class Courses extends Component
{
    use WithPagination;

    public $search;

    protected $updatesQueryString = ['search'];

    public function mount(): void
    {
        $this->search = request()->query('search', $this->search);
    }

    public function render(): View
    {

        return view('livewire.courses', [
            'courses' => $this->search === null
                ? Course::paginate(12)
                : Course::where('name', 'like', '%' . $this->search . '%')->paginate(12)
        ]);
    }

    public function addToCart(int $productId): void
    {
        Cart::add(Course::where('id', $productId)->first());
        $this->dispatch('cartUpdated');
    }

    public function removeFromCart(int $productId): void
    {
        Cart::remove($productId);
        $this->dispatch('cartUpdated');
    }

    public function getCart(): array
    {
        return Cart::get();
    }
}
