<?php

namespace App\Http\Livewire\Superadmin\Toko;

use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Store;
use App\Models\Village;
use File;
use Livewire\Component;
use Livewire\WithFileUploads;

class Toko extends Component
{
    use WithFileUploads;
    public $foto, $nama_toko, $pemilik_toko, $no_hp, $province_id, $regency_id, $district_id, $village_id, $alamat, $type, $preview_foto, $akun_id, $deskripsi;

    public function mount()
    {

        if (auth()->user()->role == 'super_admin') {
            $store = Store::where('akun_id', auth()->user()->akun_id)->first();

            if ($store) {
                $this->nama_toko = $store->nama_toko;
                $this->pemilik_toko = $store->pemilik_toko;
                $this->alamat = $store->alamat;
                $this->no_hp = $store->no_hp;
                $this->deskripsi = $store->deskripsi;
                $this->province_id = $store->province_id;
                $this->regency_id = $store->regency_id;
                $this->district_id = $store->district_id;
                $this->village_id = $store->village_id;
                $this->akun_id = $store->akun_id;
            }

        } else {
            return abort(404);
        }
    }

    protected $messages = [

        'nama_toko.required' => 'Harap isi Nama Toko !',
        'province_id.required' => 'Harap isi Provinsi !',
        'regency_id.required' => 'Harap isi Kota / Kabupaten !',
        'district_id.required' => 'Harap isi Kelurahan !',
        'village_id.required' => 'Harap isi Kelurahan !',
        'pemilik_toko.required' => 'Harap isi Pemilik Toko !',
        'alamat.required' => 'Harap isi Alamat !',
        'no_hp.required' => 'Harap isi No Telepon !',
        'no_hp.numeric' => 'Harap Masukan Angka !',
        'foto.image' => 'Harus Berupa Foto',
    ];

    public function submit()
    {
        Store::updateOrCreate(
            [
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'nama_toko' => $this->nama_toko,
                'pemilik_toko' => $this->pemilik_toko,
                'alamat' => $this->alamat,
                'no_hp' => $this->no_hp,
                'deskripsi' => $this->deskripsi,
                'province_id' => $this->province_id,
                'regency_id' => $this->regency_id,
                'district_id' => $this->district_id,
                'village_id' => $this->village_id,
            ],
        );

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Data Toko Telah ditambahkan !",
        ]);
    }

    public function updatedFoto()
    {
        $this->validate([
            'foto' => 'image',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = Store::where('akun_id', auth()->user()->akun_id)->first();

        Store::updateOrCreate(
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
        return view('livewire.superadmin.toko.toko',
            [
                'provinsi' => Province::orderBy('name', 'asc')->get(),
                'kota' => Regency::where('province_id', $this->province_id)->orderBy('name', 'asc')->get(),
                'kecamatan' => District::where('regency_id', $this->regency_id)->orderBy('name', 'asc')->get(),
                'kelurahan' => Village::where('district_id', $this->district_id)->orderBy('name', 'asc')->get(),
                'toko' => Store::where('akun_id', auth()->user()->akun_id)->first(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
