<?php

namespace App\Http\Livewire\Superadmin\TentangKami;

use App\Models\Store;
use Livewire\Component;

class TentangKami extends Component
{
    public $deskripsi;

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {

            $store = Store::where('akun_id', auth()->user()->akun_id)->first();

            if ($store) {
                $this->deskripsi = $store->deskripsi;
            }
        } else {
            return abort(404);
        }
    }

    public function submit()
    {
        Store::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'deskripsi' => $this->deskripsi,
            ],
        );

        $message = $this->deskripsi ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Tentang Kami Telah $message !",
        ]);
    }

    public function render()
    {
        return view('livewire.superadmin.tentang-kami.tentang-kami',
            [
                'store' => Store::where('akun_id', auth()->user()->akun_id)->first(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
