<?php

namespace App\Http\Livewire\Superadmin\Customer;

use App\Models\Billing;
use App\Models\Customer;
use App\Models\Detailbilling;
use App\Models\Tax;
use Livewire\Component;

class Log extends Component
{
    public $member_id, $type, $detail_id, $detail;

    public function mount($member_id, $type, $data_id, $detail)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->member_id = $member_id;
            $this->type = $type;
            $this->detail_id = $data_id;
            $this->detail = $detail;
        } else {
            return abort(404);
        }
    }

    public function render()
    {
        return view('livewire.superadmin.customer.log', [
            'billing' => Billing::where('id', $this->detail_id)->where('akun_id', $this->member_id)->first(),
            'detail_bil' => Detailbilling::where('billing_id', $this->detail_id)->where('akun_id', $this->member_id)->get(),
            'sum' => Detailbilling::where('billing_id', $this->detail_id)->where('akun_id', $this->member_id)->sum('total'),
            'customer' => Customer::where('akun_id', $this->member_id)->find($this->type),
            'tax' => Tax::where('akun_id', $this->member_id)->first(),
        ])
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
