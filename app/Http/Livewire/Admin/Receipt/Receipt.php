<?php

namespace App\Http\Livewire\Admin\Receipt;

use App\Models\Tax;
use Livewire\Component;

class Receipt extends Component
{
    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
        }
    }

    public function render()
    {
        return view('livewire.admin.receipt.receipt',
            [
                'tax' => Tax::where('akun_id', auth()->user()->akun_id)->first(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
