<?php

namespace App\Http\Livewire\Superadmin\Customer;

use App\Models\Billing;
use Livewire\Component;
use Livewire\WithPagination;

class Detail extends Component
{
    use WithPagination;
    public $detail;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $nama_meja, $data_id, $member_id, $type;
    public $perPage = 10, $search;

    public function mount($member_id,$type, $detail)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->member_id = $member_id;
            $this->type = $type;
            $this->detail = $detail;
        } else {
            return abort(404);
        }
    }

    public function render()
    {
        return view('livewire.superadmin.customer.detail',
            [
                'billing' => Billing::when($this->member_id, function ($query) {
                    $query->where('akun_id', $this->member_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')->where('customer_id', $this->type)->where('akun_id', $this->member_id)
                    ->paginate($this->perPage),
            ])
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
