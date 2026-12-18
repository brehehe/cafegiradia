<?php

namespace App\Http\Livewire\Admin\Customer;

use App\Models\Billing;
use App\Models\Customer as ModelsCustomer;
use Livewire\Component;
use Livewire\WithPagination;

class Customer extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $nama_meja, $data_id, $member_id = 0, $type;
    public $perPage = 10, $search;

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $this->type = $type;
        }
    }

    public function delete($id)
    {
        $billing = Billing::where('akun_id', auth()->user()->akun_id)->where('customer_id', $id)->get();
        foreach ($billing as $item) {
            $item->customer_id = null;
            $item->save();
        }

        $data = ModelsCustomer::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Customer Telah Dihapus !",
        ]);
    }

    public function render()
    {
        return view('livewire.admin.customer.customer',
            [
                'meja' => ModelsCustomer::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
