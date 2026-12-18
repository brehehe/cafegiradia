<?php

namespace App\Http\Livewire\Admin\Kategori;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Kategori extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $nama_kategori, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'nama_kategori', 'data_id']);
    }

    protected $messages = [
        'nama_kategori.required' => 'Harap Beri Kategori !',
    ];

    public function submit()
    {
        $data = Category::where('akun_id', auth()->user()->akun_id)->where('slug', 'uncategorized')->first();

        if (!empty($data)) {
            $this->validate([
                'nama_kategori' => 'required',
            ]);

            Category::updateOrCreate(
                [
                    'id' => $this->data_id,
                    'akun_id' => auth()->user()->akun_id,
                ],
                [
                    'slug' => Str::slug($this->nama_kategori),
                    'nama_kategori' => $this->nama_kategori,
                    'akun_id' => auth()->user()->akun_id,
                ]
            );

            $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';
        } elseif (empty($data)) {
            $this->validate([
                'nama_kategori' => 'required',
            ]);

            Category::updateOrCreate(
                [
                    'id' => $this->data_id,
                ],
                [
                    'slug' => Str::slug('Uncategorized'),
                    'nama_kategori' => 'Uncategorized',
                    'akun_id' => auth()->user()->akun_id,
                ]
            );

            Category::updateOrCreate(
                [
                    'id' => $this->data_id,
                ],
                [
                    'slug' => Str::slug($this->nama_kategori),
                    'nama_kategori' => $this->nama_kategori,
                    'akun_id' => auth()->user()->akun_id,
                ]
            );
        }

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Kategori Telah $message !",
        ]);

        $this->clear();
    }

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
        }
    }

    public function edit($id)
    {
        $result = Category::where('akun_id', auth()->user()->akun_id)->find($id);
        $this->data_id = $result->id;
        $this->nama_kategori = $result->nama_kategori;
    }

    public function delete($id)
    {
        $data = Category::where('akun_id', auth()->user()->akun_id)->find($id);
        $kategori = Menu::where('akun_id', auth()->user()->akun_id)->where('nama_kategori', $data->nama_kategori)->get();
        $slug = Category::where('akun_id', auth()->user()->akun_id)->where('slug', 'uncategorized')->first();
        $cek = $slug->nama_kategori;
        foreach ($kategori as $item) {
            $item->nama_kategori = $cek;
            $item->save();
        }
        $data = Category::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Kategori Telah Dihapus !",
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.kategori.kategori',
            [
                'kategori' => Category::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy('id', 'desc')
                    ->when(auth()->user()->akun_id, function ($query, $akun_id) {
                        return $query->where('akun_id', $akun_id);
                    })
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
