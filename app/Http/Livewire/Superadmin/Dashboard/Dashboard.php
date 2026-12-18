<?php

namespace App\Http\Livewire\Superadmin\Dashboard;

use Livewire\Component;

class Dashboard extends Component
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
        return view('livewire.superadmin.dashboard.dashboard')->extends('layouts.sadmin.app')
        ->section('content');
    }
}
