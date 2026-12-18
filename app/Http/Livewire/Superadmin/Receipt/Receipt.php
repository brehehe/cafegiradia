<?php

namespace App\Http\Livewire\Superadmin\Receipt;

use App\Models\Tax;
use Livewire\Component;

class Receipt extends Component
{
    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {

        } else {
            return abort(404);
        }
    }

    public function render()
    {
        return view('livewire.superadmin.receipt.receipt',
            [
                'tax' => Tax::where('akun_id', auth()->user()->akun_id)->first(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
