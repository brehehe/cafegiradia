<?php

namespace App\Http\Livewire\Auth;

use App\Models\Category;
use App\Models\Configuration;
use App\Models\IngredientsCategory;
use App\Models\Store;
use App\Models\Tax;
use App\Models\Time;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;

class Register extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $registered = 0;

    protected $messages = [
        'name.required' => 'Harap isi Nama / Username !',
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'password.required' => 'Harap isi Password !',
    ];

    public function mount()
    {
        if (auth()->user()) {

            return redirect('/admin');
        }
    }

    public function render()
    {
        return view('livewire.auth.register')
            ->extends('layouts.admin.app')
            ->section('content');
    }

    public function register()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'admin' => 'admin',
            'role' => 'super_admin',
            'user_id' => Str::uuid(),
            'akun_id' => 'Str::random(9)',
            'password' => Hash::make($this->password),
            'tanggal' => date('Y-m-d'),
        ]);

        Category::updateOrCreate(
            [
                'akun_id' => $user->akun_id,
            ],
            [
                'slug' => Str::slug('Uncategorized'),
                'nama_kategori' => 'Uncategorized',
                'akun_id' => $user->akun_id,
            ]
        );

        IngredientsCategory::updateOrCreate(
            [
                'akun_id' => $user->akun_id,
            ],
            [
                'slug' => Str::slug('Uncategorized'),
                'nama_kategori' => 'Uncategorized',
                'akun_id' => $user->akun_id,
            ]
        );

        Tax::updateOrCreate(
            [
                'akun_id' => $user->akun_id,
            ],
            [
                'aktif' => '0',
            ],
        );

        $data = array([
            'buka' => '0',
            'hari' => 'Senin',
            'akun_id' => $user->akun_id,
        ],
            [
                'buka' => '0',
                'hari' => 'Selasa',
                'akun_id' => $user->akun_id,
            ],
            [
                'buka' => '0',
                'hari' => 'Rabu',
                'akun_id' => $user->akun_id,
            ],
            [
                'buka' => '0',
                'hari' => 'Kamis',
                'akun_id' => $user->akun_id,
            ],
            [
                'buka' => '0',
                'hari' => "Jum'at",
                'akun_id' => $user->akun_id,
            ],
            [
                'buka' => '0',
                'hari' => 'Sabtu',
                'akun_id' => $user->akun_id,
            ],
            [
                'buka' => '0',
                'hari' => 'Minggu',
                'akun_id' => $user->akun_id,
            ]);

        Time::insert($data);

        Configuration::updateOrCreate(
            [
                'akun_id' => $user->akun_id,
            ],
            [
                'foto' => null,
                'alamat' => null,
                'email' => null,
                'no_hp' => null,
                'deskripsi' => null,
                'fax' => null,
            ],
        );

        Store::updateOrCreate(
            [
                'akun_id' => $user->akun_id,
            ],
            [
                'nama_toko' => null,
                'pemilik_toko' => null,
                'alamat' => null,
                'no_hp' => null,
                'deskripsi' => null,
                'province_id' => null,
                'regency_id' => null,
                'district_id' => null,
                'village_id' => null,
                'foto' => null,
            ],
        );

        $this->dispatchBrowserEvent('alert', [
            'timer' => 1500, 'type' => 'success', 'message' => "Akun Anda Telah Terdaftar!",
        ]);
        $this->registered = 1;
    }
}
