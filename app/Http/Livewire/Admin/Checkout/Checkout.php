<?php

namespace App\Http\Livewire\Admin\Checkout;

use App\Models\Tax;
use Livewire\Component;
use File;
use Livewire\WithFileUploads;

class Checkout extends Component
{
    use WithFileUploads;
    public $aktif, $jumlah = 0, $note, $foto, $cek = 0;

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $tax = Tax::where('akun_id', auth()->user()->akun_id)->first();
            if ($tax) {
                $this->aktif = $tax->aktif;
                $this->jumlah = $tax->jumlah;
                $this->note = $tax->note;
            }
        }
    }

    protected $messages = [
        // Menu
        'jumlah.required'   => 'Harap Beri Jumlah',
        'jumlah.numeric'    => 'Harap Beri Angka',
        'jumlah.min'        => 'Harap Beri Angka 1 - 100',
        'jumlah.max'        => 'Harap Beri Angka 1 - 100',
        'foto.max'          => 'Upload Max File 10mb',
        'foto.required'     => 'Harap Beri Foto !',
        'foto.image'        => 'File Harus Berupa Gambar !',
    ];

    public function updatedAktif()
    {
        if ($this->aktif == '0') {
            Tax::updateOrCreate(
                [
                    'akun_id' => auth()->user()->akun_id,
                ],
                [
                    'aktif' => $this->aktif,
                    'jumlah' => null,
                ],
            );

            $this->reset('jumlah');
        } else {
            Tax::updateOrCreate(
                [
                    'akun_id' => auth()->user()->akun_id,
                ],
                [
                    'aktif' => $this->aktif,
                ],
            );
        }

    }

    public function updated($name)
    {
        $this->validateOnly($name, [
            'jumlah' => 'required|numeric|min:0|max:100',
        ]);
    }

    public function updatedFoto()
    {
        $this->validate([
            'foto'                        => 'max:10240'
        ]);
        if ($this->foto) $filepath = $this->foto->store('upload');

        $get_old = Tax::where('akun_id', auth()->user()->akun_id)->first();

        Tax::updateOrCreate(
            [
                'akun_id'                   => auth()->user()->akun_id,
            ],
            [
                'foto'                    => $this->foto != null ? $filepath : ($get_old != null ? $get_old->foto : null),

            ]
        );

        if ($this->foto) {
            if ($get_old != null) {
                File::delete(public_path('storage/' . $get_old->foto));
            }
        }

        $message = $get_old ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Foto Telah $message !"
        ]);
    }

    public function updatedJumlah()
    {
        Tax::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'jumlah' => $this->jumlah,
            ],
        );
    }

    public function updatedNote()
    {
        Tax::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'note' => $this->note,
            ],
        );
    }

    public function render()
    {
        return view('livewire.admin.checkout.checkout',
            [
                'tax' => Tax::where('akun_id', auth()->user()->akun_id)->first(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
