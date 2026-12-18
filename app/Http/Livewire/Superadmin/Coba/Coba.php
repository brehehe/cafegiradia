<?php

namespace App\Http\Livewire\Superadmin\Coba;

use Livewire\Component;

class Coba extends Component
{
    public $type;

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
        } else {
            return abort(404);
        }
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.superadmin.coba.coba')
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
