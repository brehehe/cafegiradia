<?php

namespace App\Http\Livewire\Admin\Staff;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Staff extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $data_id, $email, $password, $nama_lengkap, $no_hp, $alamat, $role;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $this->type = $type;

            if (is_numeric($this->type)) {

                $result = User::where('akun_id', auth()->user()->akun_id)->find($type);
                $this->data_id = $result->id;
                $this->email = $result->email;
                $this->nama_lengkap = $result->name;
                $this->no_hp = $result->no_hp;
                $this->alamat = $result->alamat;
                $this->role = $result->role;
            }
        }
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    protected $messages = [
        // Menu
        'nama_lengkap.required' => 'Harap Beri Nama Lengkap !',
        'password.required' => 'Harap Beri Password !',
        'no_hp.required' => 'Harap Beri Nomor Telepon !',
        'alamat.required' => 'Harap Beri Alamat !',
        'role.required' => 'Harap Beri Role !',

        // Supplier
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'email.unique' => 'Harap Masukan Email yang Lain!',
    ];

    public function clear()
    {
        $this->reset(['data_id', 'nama_lengkap', 'password', 'no_hp', 'alamat', 'role', 'email']);
    }

    public function submit()
    {
        $this->validate([
            'email' => !$this->data_id ? 'required|email|unique:users,email,except,id' : 'nullable',
            'password' => !$this->data_id ? 'required' : 'nullable',
            'role' => 'required',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
            'nama_lengkap' => 'required',
        ]);

        User::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => $this->role,
                'name' => $this->nama_lengkap,
                'no_hp' => $this->no_hp,
                'alamat' => $this->alamat,
                'akun_id' => auth()->user()->akun_id,
                'tanggal' => auth()->user()->tanggal,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';
        $role = ucfirst($this->role);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Staff $this->nama_lengkap - $role Telah $message !",
        ]);

        if ($this->type == 'tambah') {

            $this->clear();
            $this->changemount('data');
        } elseif ($this->type == $this->data_id) {

            $this->clear();
            $this->changemount($this->type);
        }
    }

    public function delete($id)
    {
        $data = User::where('akun_id', auth()->user()->akun_id)->find($id);
        File::delete(public_path('storage/' . $data->foto));
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Staff Telah Dihapus !",
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.staff.staff',
            [
                'menu' => User::search($this->search)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
