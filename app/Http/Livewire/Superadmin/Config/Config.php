<?php

namespace App\Http\Livewire\Superadmin\Config;

use Livewire\Component;

class Config extends Component
{
    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            # code...
        } else {
            return abort(404);
        }
    }

    public function render()
    {
        return view('livewire.superadmin.config.config');
    }
}
