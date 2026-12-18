<?php

namespace App\Http\Livewire\Superadmin\Diskon;

use App\Models\Discount;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Diskon extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $nama_diskon, $jumlah = 0, $tipe = 1, $data_id, $random = 1;
    public $perPage = 10, $search, $kode_random, $kode_manual, $member_id = 0;
    public $type;
    public $sortField = 'id';
    public $sortAsc = true, $from, $to, $deskripsi;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'nama_diskon', 'jumlah', 'tipe', 'data_id', 'kode_manual', 'kode_random', 'random', 'from', 'to', 'deskripsi']);
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
        } else {
            return abort(404);
        }
    }

    protected $messages = [
        'nama_diskon.required' => 'Harap Beri Nama Diskon !',
        'kode_manual.required' => 'Harap Beri Kode !',
        'deskripsi.required' => 'Harap Beri Deskripsi !',
        'jumlah.required' => 'Harap Beri Jumlah !',
        'jumlah.numeric' => 'Harap Beri Angka !',
        'jumlah.min' => 'Harap Beri Min 1 !',
        'jumlah.max' => 'Harap Beri Max 100 !',
    ];

    public function updatedRandom()
    {
        if ($this->random == '2') {
            $this->kode_random = Str::random(8);
        }
    }

    public function submit()
    {
        if ($this->random == 1) {
            $this->validate([
                'jumlah' => $this->tipe == '1' ? 'required|min:0|max:100|numeric' : 'required|numeric',
                'nama_diskon' => 'required',
                'kode_manual' => 'required',
                'from' => 'required',
                'to' => 'required',
            ]);
        } else {
            $this->validate([
                'jumlah' => $this->tipe == '1' ? 'required|min:0|max:100|numeric' : 'required|numeric',
                'nama_diskon' => 'required',
                'from' => 'required',
                'to' => 'required',
            ]);
        }

        Discount::updateOrCreate(
            [
                'id' => $this->data_id,
                'akun_id' => auth()->user()->akun_id,
            ],
            [
                'nama_diskon' => $this->nama_diskon,
                'jumlah' => $this->jumlah,
                'kode' => $this->random == '1' ? $this->kode_manual : $this->kode_random,
                'random' => $this->random,
                'tipe' => $this->tipe,
                'from' => $this->from,
                'to' => $this->to,
                'deskripsi' => $this->deskripsi,
                'akun_id' => auth()->user()->akun_id,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Diskon Telah $message !",
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result = Discount::where('akun_id', auth()->user()->akun_id)->find($id);
        $this->data_id = $result->id;
        $this->nama_diskon = $result->nama_diskon;
        $this->jumlah = $result->jumlah;
        $this->tipe = $result->tipe;
        $this->random = $result->random;
        $this->from = $result->from;
        $this->to = $result->to;
        $this->deskripsi = $result->deskripsi;
        if ($this->random == 1) {
            $this->kode_manual = $result->kode;
        } elseif ($this->random == 2) {
            $this->kode_random = $result->kode;
        }
    }

    public function delete($id)
    {
        $data = Discount::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Diskon Telah Dihapus !",
        ]);
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortAsc = !$this->sortAsc;
        } else {
            $this->sortAsc = true;
        }

        $this->sortField = $field;
    }

    public function render()
    {
        return view(
            'livewire.superadmin.diskon.diskon',
            [
                'diskon' => Discount::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')

                    ->paginate($this->perPage),
                'diskon_a' => Discount::when($this->member_id, function ($query) {
                    $query->where('akun_id', $this->member_id);
                })
                    ->search(trim($this->search))->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')

                    ->paginate($this->perPage),
                'user' => User::get(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
