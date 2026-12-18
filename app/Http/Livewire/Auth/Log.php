<?php

namespace App\Http\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Log extends Component
{
    public function render()
    {
        return view('livewire.auth.log');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
