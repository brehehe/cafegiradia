<?php

namespace App\Http\Livewire\Admin\Diskon;

use App\Models\Discount;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Diskon extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $nama_diskon, $jumlah, $tipe = 1, $data_id, $random = 1;

    public $perPage = 10, $search, $kode_random, $kode_manual;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'nama_diskon', 'jumlah', 'tipe', 'data_id', 'kode_manual', 'kode_random', 'random']);
    }

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
        }
    }

    protected $messages = [
        'nama_diskon.required' => 'Harap Beri Nama Diskon !',
        'kode_manual.required' => 'Harap Beri Kode !',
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
                'jumlah' => $this->tipe == '1' ? 'required|min:1|max:100|numeric' : 'required|numeric',
                'nama_diskon' => 'required',
                'kode_manual' => 'required',
            ]);
        } else {
            $this->validate([
                'jumlah' => $this->tipe == '1' ? 'required|min:1|max:100|numeric' : 'required|numeric',
                'nama_diskon' => 'required',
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

    public function render()
    {
        return view(
            'livewire.admin.diskon.diskon',
            [
                'diskon' => Discount::when(auth()->user()->akun_id, function ($query) {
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
