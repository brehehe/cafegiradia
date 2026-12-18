<?php

namespace App\Http\Livewire\Superadmin\Customer;

use App\Models\Billing;
use App\Models\Customer as ModelsCustomer;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Customer extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $nama_meja, $data_id, $member_id = 0, $type;
    public $perPage = 10, $search;
    public $sortField ='id';
    public $sortAsc = true;

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
        } else {
            return abort(404);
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

    public function sortBy($field)
    {
        if($this->sortField === $field)
        {
            $this->sortAsc = ! $this->sortAsc;
        } else {
            $this->sortAsc = true;
        }

        $this->sortField = $field;
    }

    public function render()
    {
        return view('livewire.superadmin.customer.customer',
            [
                'meja' => ModelsCustomer::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->paginate($this->perPage),
                'meja_a' => ModelsCustomer::when($this->member_id, function ($query) {
                    $query->where('akun_id', $this->member_id);
                })
                    ->search(trim($this->search))
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->paginate($this->perPage),
                'user' => User::get(),
            ]
        )->extends('layouts.sadmin.app')
            ->section('content');
    }
}
