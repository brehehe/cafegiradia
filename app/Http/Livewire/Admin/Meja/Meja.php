<?php

namespace App\Http\Livewire\Admin\Meja;

use App\Models\Table;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Meja extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $nama_meja, $data_id;
    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'nama_meja', 'data_id']);
    }

    protected $messages = [
        'nama_meja.required'    => 'Harap Beri Nama Meja !',
    ];

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
        }
    }

    public function submit()
    {
        $this->validate([
            'nama_meja'    => 'required',
        ]);

        Table::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'slug'          => Str::slug($this->nama_meja),
                'nama_meja'      => $this->nama_meja,
                'akun_id'           => auth()->user()->akun_id,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Kategori Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result             = Table::where('akun_id',auth()->user()->akun_id)->find($id);
        $this->data_id      = $result->id;
        $this->nama_meja    = $result->nama_meja;
    }

    public function delete($id)
    {
        $data = Table::where('akun_id',auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Kategori Telah Dihapus !"
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.meja.meja',
            [
                'meja' => Table::when(auth()->user()->akun_id, function ($query) {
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
