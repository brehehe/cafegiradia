<?php

namespace App\Http\Livewire\Admin\Konfigurasi;

use App\Models\Configuration;
use File;
use Livewire\Component;
use Livewire\WithFileUploads;
use Validator;

class Konfigurasi extends Component
{
    use WithFileUploads;

    public $foto, $email, $alamat, $no_telp, $deskripsi, $fax;

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $data = Configuration::where('akun_id', auth()->user()->akun_id)->first();
            if ($data) {
                $this->alamat = $data->alamat;
                $this->email = $data->email;
                $this->no_telp = $data->no_hp;
                $this->deskripsi = $data->deskripsi;
                $this->fax = $data->fax;
            }
        }
    }

    protected $messages = [
        'email.email'           => 'Beri tanda @ | Contoh : admin@gmail.com',
        'email.without_spaces'  => 'Tidak Boleh Ada Spasi',
        'foto.image'  => 'Harus Berupa Foto',
    ];

    public function updated($name)
    {
        Validator::extend('without_spaces', function($attr, $value){
            return preg_match('/^\S*$/u', $value);
        });

        $this->validateOnly($name, [
            'email' => 'email|without_spaces',
        ]);
    }

    public function updatedAlamat()
    {
        Configuration::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'alamat' => $this->alamat,
            ],
        );
    }

    public function updatedFax()
    {
        Configuration::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'fax' => $this->fax,
            ],
        );
    }

    public function updatedDeskripsi()
    {
        Configuration::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'deskripsi' => $this->deskripsi,
            ],
        );
    }

    public function updatedNoTelp()
    {
        Configuration::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'no_hp' => $this->no_telp,
            ],
        );

        $message = $this->no_telp ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Nomor Telpon Telah $message !",
        ]);
    }

    public function updatedEmail()
    {
        Configuration::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'email' => $this->email,
            ],
        );
    }

    public function updatedFoto()
    {
        $this->validate([
            'foto'   => 'image',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = Configuration::where('akun_id', auth()->user()->akun_id)->first();

        Configuration::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'foto' => $this->foto != null ? $filepath : ($get_old != null ? $get_old->foto : null),

            ]
        );

        if ($this->foto) {
            if ($get_old != null) {
                File::delete(public_path('storage/' . $get_old->foto));
            }
        }

        $message = $get_old ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Foto Telah $message !",
        ]);

        $this->reset('foto');
    }

    public function render()
    {
        return view('livewire.admin.konfigurasi.konfigurasi',
            [
                'data' => Configuration::where('akun_id', auth()->user()->akun_id)->first(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
