<?php

namespace App\Http\Livewire\Main\Receipt;

use App\Models\Billing;
use App\Models\Detailbilling;
use App\Models\Tax;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;

class Receipt extends Component
{
    public function mount($type)
    {
        $this->type = $type;
        $data = User::where('akun_id', $this->type)->first();

        if (empty($data)) {
            return abort(404);
        } else {
            session()->put('type', $data->akun_id);
            if (session()->has('rand')) {

            } else {
                session()->put('rand', Str::random(9));
            }
        }
    }

    public function back()
    {
        session()->flush();
        $this->redirect('/'.$this->type);
    }

    public function render()
    {
        return view('livewire.main.receipt.receipt',
            [
                'billing'   => Billing::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->first(),
                'detail'    => Detailbilling::where('akun_id', session()->get('type'))->get(),
                'tax'       => Tax::where('akun_id', session()->get('type'))->first(),
            ]
        )
        ->extends('layouts.main.receipt')
        ->section('content');
    }
}
