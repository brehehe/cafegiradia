<?php

namespace App\Http\Livewire\Main\Components;

use App\Models\Transaction;
use Livewire\Component;

class Mobile extends Component
{
    public $cartTotal = 0, $cartSum = 0;

    protected $listeners = [
        'pembelianUpdated' => 'updateCartTotal',
        'remove' => 'updateCartTotal',
        'clearCart' => 'updateCartTotal',
    ];

    public function delete($id)
    {
        $data = Transaction::where('akun_id', auth()->user()->akun_id)->find($id);
        if (!empty($data)) {
            $data->delete();
        }

        $this->emit('pembelianUpdated');
    }

    public function mount()
    {
        $this->cartTotal = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id');
        $this->cartSum = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total');
    }

    public function updateCartTotal()
    {
        $this->cartTotal = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id');
        $this->cartSum = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total');
    }

    public function render()
    {
        return view('livewire.main.components.mobile',
            [
                'billing' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get(),
            ]
        );
    }
}
