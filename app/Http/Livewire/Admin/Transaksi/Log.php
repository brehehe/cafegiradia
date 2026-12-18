<?php

namespace App\Http\Livewire\Admin\Transaksi;

use App\Models\Billing;
use App\Models\Detailbilling;
use App\Models\Tax;
use Livewire\Component;

class Log extends Component
{
    public $type, $cek;
    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $this->type = $type;
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.transaksi.log',
            [
                'billing'   => Billing::where('id', $this->type)->where('akun_id', auth()->user()->akun_id)->first(),
                'detail'    => Detailbilling::where('billing_id', $this->type)->where('akun_id', auth()->user()->akun_id)->get(),
                'sum'       => Detailbilling::where('billing_id', $this->type)->where('akun_id', auth()->user()->akun_id)->sum('total'),
                'tax'       => Tax::where('akun_id', auth()->user()->akun_id)->first(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
