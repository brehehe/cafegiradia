<?php

namespace App\Http\Livewire\Superadmin\Components;

use App\Models\Billing;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Navigation extends Component
{
    public $user_id;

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
        return view('livewire.superadmin.components.navigation'
        );
    }
}
