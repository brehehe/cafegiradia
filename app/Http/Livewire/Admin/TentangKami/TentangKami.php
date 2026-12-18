<?php

namespace App\Http\Livewire\Admin\TentangKami;

use App\Models\Store;
use Livewire\Component;

class TentangKami extends Component
{
    public $deskripsi;

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $store = Store::where('akun_id', auth()->user()->akun_id)->first();

            if ($store) {
                $this->deskripsi = $store->deskripsi;
            }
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
        return view('livewire.admin.tentang-kami.tentang-kami',
            [
                'store' => Store::where('akun_id', auth()->user()->akun_id)->first(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
