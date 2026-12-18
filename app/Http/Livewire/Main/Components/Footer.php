<?php

namespace App\Http\Livewire\Main\Components;

use App\Models\Configuration;
use App\Models\Time;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        return view(
            'livewire.main.components.footer',
            [
                'waktu'     => Time::where('akun_id', session()->get('type'))->get(),
                'konfig'    => Configuration::where('akun_id', session()->get('type'))->first()
            ]
        );
    }
}
