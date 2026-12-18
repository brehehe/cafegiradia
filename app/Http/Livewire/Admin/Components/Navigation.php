<?php

namespace App\Http\Livewire\Admin\Components;

use App\Models\Billing;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Navigation extends Component
{
    public $user_id;

    public function render()
    {
        return view('livewire.admin.components.navigation'
        );
    }
}
