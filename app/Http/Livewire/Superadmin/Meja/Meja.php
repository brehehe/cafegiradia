<?php

namespace App\Http\Livewire\Superadmin\Meja;

use App\Models\Table;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Meja extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $nama_meja, $data_id, $member_id = 0, $type;
    public $perPage = 10, $search;

    public $sortField ='id';
    public $sortAsc = true;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'nama_meja', 'data_id']);
    }

    protected $messages = [
        'nama_meja.required' => 'Harap Beri Nama Meja !',
    ];

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
        } else {
            return abort(404);
        }
    }

    public function submit()
    {
        $this->validate([
            'nama_meja' => 'required',
        ]);

        Table::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'slug' => Str::slug($this->nama_meja),
                'nama_meja' => $this->nama_meja,
                'akun_id' => auth()->user()->akun_id,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Kategori Telah $message !",
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result = Table::where('akun_id', auth()->user()->akun_id)->find($id);
        $this->data_id = $result->id;
        $this->nama_meja = $result->nama_meja;
    }

    public function delete($id)
    {
        $data = Table::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Kategori Telah Dihapus !",
        ]);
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
        return view(
            'livewire.superadmin.meja.meja',
            [
                'meja' => Table::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->paginate($this->perPage),
                'meja_a' => Table::when($this->member_id, function ($query) {
                    $query->where('akun_id', $this->member_id);
                })
                    ->search(trim($this->search))
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->paginate($this->perPage),
                'user' => User::get(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
