<?php

namespace App\Http\Livewire\Admin\Transaksi;

use App\Models\Billing;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Transaksi extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];


    public $perPage = 10, $search;

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
        }
    }

    public function konfirmasi($id, $label)
    {
        Billing::updateorCreate(
            [
                'id'                => $id,
            ],
            [
                'label'             => $label,
            ]
        );

        $this->emit('refreshComponent');
    }

    public function render()
    {
        return view(
            'livewire.admin.transaksi.transaksi',
            [
                'billing'      => Billing::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
