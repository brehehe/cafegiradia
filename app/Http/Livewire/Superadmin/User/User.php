<?php

namespace App\Http\Livewire\Superadmin\User;

use App\Models\Billing;
use App\Models\Buy;
use App\Models\Category;
use App\Models\Configuration;
use App\Models\Contact;
use App\Models\Detailbilling;
use App\Models\Detailbuy;
use App\Models\Detailmenu;
use App\Models\Discount;
use App\Models\Menu;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\Table;
use App\Models\Tax;
use App\Models\Time;
use App\Models\Transaction;
use App\Models\User as ModelsUser;
use App\Models\Voucher;
use File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class User extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $type, $perPage = 10;
    public $search;
    public $name, $email, $password, $no_hp, $alamat, $nama_cafe, $data_id;
    public $user_id;
    public $password_confirmation, $akun_id, $role;
    public $sortField = 'id';
    public $sortAsc = true;

    public function close()
    {
        $this->reset('password', 'password_confirmation', 'user_id');
    }

    public function submit()
    {
        if ($this->type == 'tambah') {
            $this->validate([
                'name' => 'required', 'nama_cafe' => 'required',
                'email' => 'required|email|unique:users',
                'no_hp' => 'required',
                'alamat' => 'required',
            ]);
        } else {
            $this->validate([
                'name' => 'required', 'nama_cafe' => 'required',
                'email' => 'required|email',
                'no_hp' => 'required',
                'alamat' => 'required',
            ]);
        }

        if ($this->akun_id) {
            $akun_id = $this->akun_id;
        } else {
            $akun_id = Str::random(9);
        }

        if ($this->role) {
            $role = $this->role;
        } else {
            $role = 'admin';
        }

        $user = ModelsUser::updateOrCreate(
            [
                'id' => $this->data_id,
                'akun_id' => $akun_id,
                'role' => $role,
            ],
            [
                'email' => $this->email,
                'name' => $this->name,
                'nama_cafe' => $this->nama_cafe,
                'alamat' => $this->alamat,
                'no_hp' => $this->no_hp,
                'password' => $this->password ? $this->password : Hash::make($akun_id),
                'user_id' => Str::uuid(),
                'tanggal' => date('Y-m-d'),
                'admin' => 'admin',
            ]
        );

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

        Store::updateOrCreate(
            [
                'akun_id' => $user->akun_id,
            ],
            [
                'pemilik_toko' => $this->name,
                'nama_toko' => $this->nama_cafe,
                'alamat' => $this->alamat,
                'no_hp' => $this->no_hp,
                'deskripsi' => null,
                'province_id' => null,
                'regency_id' => null,
                'district_id' => null,
                'village_id' => null,
                'foto' => null,
            ],
        );

        Tax::updateOrCreate(
            [
                'akun_id' => $user->akun_id,
            ],
            [
                'aktif' => '0',
            ],
        );

        if ($this->akun_id) {

        } else {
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
        }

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

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Registarasi Pelanggan Telah $message !",
        ]);

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        if ($this->type == 'tambah') {

            $this->clear();
            $this->changemount('data');
        } elseif ($this->type == $this->data_id) {

            $this->clear();
            $this->changemount($this->type);
        }

    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function clear()
    {
        $this->reset('data_id', 'email', 'name', 'no_hp', 'alamat');
    }

    public function delete($id)
    {
        $user = ModelsUser::find($id);
        $data = Menu::where('akun_id', $user->akun_id)->get();
        foreach ($data as $item) {
            File::delete(public_path('storage/' . $item->foto));
            $item->delete();
        }
        $data = Menu::where('akun_id', $user->akun_id)->delete();
        $data = Billing::where('akun_id', $user->akun_id)->delete();
        $data = Buy::where('akun_id', $user->akun_id)->delete();
        $data = Category::where('akun_id', $user->akun_id)->delete();
        $data = Contact::where('akun_id', $user->akun_id)->delete();
        $data = Detailbilling::where('akun_id', $user->akun_id)->delete();
        $data = Detailbuy::where('akun_id', $user->akun_id)->delete();
        $data = Detailmenu::where('akun_id', $user->akun_id)->delete();
        $data = Discount::where('akun_id', $user->akun_id)->delete();
        $store = Store::where('akun_id', $user->akun_id)->first();
        if ($store->foto) {
            File::delete(public_path('storage/' . $store->foto));
        }
        $store->delete();
        $data = Supplier::where('akun_id', $user->akun_id)->delete();
        $data = Table::where('akun_id', $user->akun_id)->delete();
        $tax = Tax::where('akun_id', $user->akun_id)->first();
        if ($tax->foto) {
            File::delete(public_path('storage/' . $tax->foto));
        }
        $tax->delete();
        $data = Time::where('akun_id', $user->akun_id)->delete();
        $data = Transaction::where('akun_id', $user->akun_id)->delete();
        $data = Voucher::where('akun_id', $user->akun_id)->delete();
        $user = ModelsUser::where('akun_id', $user->akun_id)->get();

        foreach ($user as $item) {
            $item->delete();
        }

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Berhasil Reset Data !",
        ]);
    }

    protected $messages = [
        'name.required' => 'Harap isi Nama !',
        'nama_cafe.required' => 'Harap isi Nama Cafe !',
        'no_hp.required' => 'Harap isi Nomor Hp !',
        'alamat.required' => 'Harap isi Alamat !',
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'password.required' => 'Password Tidak Boleh Kosong',
        'password_confirmation.required' => 'Konfirmasi Password Tidak Boleh Kosong',
        'password_confirmation.same' => 'Konfirmasi Kata Sandi harus sesuai dengan Kata Sandi',
    ];

    protected $rules = [
        'password' =>
        [
            'required',
        ],
        'password_confirmation' =>
        [
            'required',
            'same:password',
        ],
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
            if (is_numeric($this->type)) {
                $user = ModelsUser::find($type);
                $this->name = $user->name;
                $this->email = $user->email;
                $this->no_hp = $user->no_hp;
                $this->alamat = $user->alamat;
                $this->data_id = $user->id;
                $this->role = $user->role;
                $this->password = $user->password;
                $this->akun_id = $user->akun_id;
            }
        } else {
            return abort(404);
        }
    }

    public function user($user_id)
    {
        $user = ModelsUser::find($user_id);

        if ($user) {
            $this->user_id = $user->id;
        }
    }

    public function updatePassword()
    {
        $this->validate([
            'password' => 'required',
            'password_confirmation' => 'required|same:password',
        ]);

        $user = ModelsUser::find($this->user_id);

        $user->password = Hash::make($this->password);
        $user->save();
        $name = $user->name;

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Update Password $name Berhasil Dirubah !",
        ]);

        $this->reset('password', 'password_confirmation', 'user_id');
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
        return view('livewire.superadmin.user.user',
            [
                'user' => ModelsUser::search($this->search)
                ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                ->paginate($this->perPage),
            ])
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
