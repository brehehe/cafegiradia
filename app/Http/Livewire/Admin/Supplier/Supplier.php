<?php

namespace App\Http\Livewire\Admin\Supplier;

use App\Models\Supplier as ModelsSupplier;
use Livewire\Component;
use Livewire\WithPagination;

class Supplier extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $email, $nama_lengkap, $alamat, $no_hp;

    public $modal;

    public $perPage = 10, $search;

    public $type, $data_id, $detail_id;

    public $kategori_id, $nama_kategori, $view;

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

                $result = ModelsSupplier::where('akun_id', auth()->user()->akun_id)->find($type);
                $this->data_id = $result->id;
                $this->email = $result->email;
                $this->nama_lengkap = $result->nama_lengkap;
                $this->alamat = $result->alamat;
                $this->no_hp = $result->no_hp;
            }
        }
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    protected $messages = [
        // Menu
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'nama_lengkap.required' => 'Harap isi Nama Lengkap !',
        'alamat.required' => 'Harap isi Alamat !',
        'no_hp.required' => 'Harap isi No Telepon !',
        'no_hp.numeric' => 'Harap Masukan Angka !',
    ];

    public function clear()
    {
        $this->reset(['data_id', 'email', 'nama_lengkap', 'alamat', 'no_hp']);
    }

    public function submit()
    {
        $this->validate([
            'email' => 'required|email',
            'nama_lengkap' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required|numeric',
        ]);

        ModelsSupplier::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'email' => $this->email,
                'nama_lengkap' => $this->nama_lengkap,
                'alamat' => $this->alamat,
                'no_hp' => $this->no_hp,
                'akun_id' => auth()->user()->akun_id,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Menu Telah $message !",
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

    public function delete($id)
    {
        $data = ModelsSupplier::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Menu Telah Dihapus !",
        ]);
    }

    // DetailGallery

    public function render()
    {
        return view(
            'livewire.admin.supplier.supplier',
            [
                'supplier' => ModelsSupplier::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
