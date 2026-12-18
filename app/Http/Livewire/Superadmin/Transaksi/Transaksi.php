<?php

namespace App\Http\Livewire\Superadmin\Transaksi;

use App\Models\Billing;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Transaksi extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $data_id, $detail, $total;

    public $perPage = 10, $search, $nominal;

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {

        } else {
            return abort(404);
        }
    }

    public function view($id)
    {
        $this->data_id = $id;
        $this->detail = Billing::find($this->data_id);
        $harga = Billing::find($this->data_id);
        $this->total = $harga->nominal;
    }

    public function submit()
    {
        $this->validate(
            [
                'nominal' => 'required|numeric|min:'.$this->total,
            ]
        );

        $billing = Billing::find($this->data_id);
        $billing->bayar = $this->nominal;
        $billing->kembalian = $this->nominal - $this->total;
        $billing->save();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Berhasil Memasukan Angka Nominal",
        ]);

        $this->emit('Popup');
        $this->reset('data_id', 'detail', 'nominal');
    }

    public function close()
    {
        $this->reset('data_id', 'detail', 'nominal');
    }

    public function konfirmasi($id, $label)
    {
        Billing::updateorCreate(
            [
                'id' => $id,
            ],
            [
                'label' => $label,
            ]
        );

        $this->emit('refreshComponent');
    }

    public function render()
    {
        return view(
            'livewire.superadmin.transaksi.transaksi',
            [
                'billing' => Billing::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
