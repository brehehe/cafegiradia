<?php

namespace App\Http\Livewire\Main\Components;

use App\Models\Transaction;
use Livewire\Component;

class Sticky extends Component
{
    public $billing, $cartTotal = 0;

    protected $listeners = [
        'pembelianUpdated'  => 'updateCartTotal',
        'remove'            => 'updateCartTotal',
        'clearCart'         => 'updateCartTotal',
    ];

    public function mount()
    {
        $this->cartTotal = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id');
    }

    public function updateCartTotal()
    {
        $this->cartTotal = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id');
    }

    public function render()
    {
        return view('livewire.main.components.sticky');
    }
}
