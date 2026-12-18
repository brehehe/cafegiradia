<?php

namespace App\Http\Livewire\Admin\Config;

use Livewire\Component;

class Config extends Component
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
        return view('livewire.admin.config.config');
    }
}
