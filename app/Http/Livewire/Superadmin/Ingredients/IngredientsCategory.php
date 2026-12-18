<?php

namespace App\Http\Livewire\Superadmin\Ingredients;

use App\Models\IngredientsCategory as ModelsIngredientsCategory;
use App\Models\Ingredients;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class IngredientsCategory extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];

    public $nama_kategori, $data_id, $member_id = '0';

    public $perPage = 10, $search, $type;

    public $sortField = 'id';
    public $sortAsc = true;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'nama_kategori', 'data_id']);
    }

    protected $messages = [
        'nama_kategori.required' => 'Harap Beri Katagori Bahan !',
    ];

    public function submit()
    {
        $this->validate([
            'nama_kategori' => 'required',
        ]);

        if ($this->data_id) {
            $data = ModelsIngredientsCategory::where('akun_id', auth()->user()->akun_id)->find($this->data_id);
            $kategori = Ingredients::where('akun_id', auth()->user()->akun_id)->where('ingredients_category', $data->nama_kategori)->get();
            foreach ($kategori as $item) {
                $item->nama_kategori = $this->name_kategori;
                $item->save();
            }
        }

        ModelsIngredientsCategory::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'slug' => Str::slug($this->nama_kategori),
                'nama_kategori' => $this->nama_kategori,
                'akun_id' => Auth::user()->akun_id,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Katagori Bahan Telah $message !",
        ]);

        $this->clear();
    }

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
        } else {
            return abort(404);
        }
    }

    public function edit($id)
    {
        $result = ModelsIngredientsCategory::where('akun_id', Auth::user()->akun_id)->find($id);
        $this->data_id = $result->id;
        $this->nama_kategori = $result->nama_kategori;
    }

    public function delete($id)
    {
        $data = ModelsIngredientsCategory::where('akun_id', auth()->user()->akun_id)->find($id);
        $kategori = Ingredients::where('akun_id', auth()->user()->akun_id)->where('nama_kategori', $data->nama_kategori)->get();
        $slug = ModelsIngredientsCategory::where('akun_id', auth()->user()->akun_id)->where('slug', 'uncategorized')->first();
        $cek = $slug->nama_kategori;
        foreach ($kategori as $item) {
            $item->nama_kategori = $cek;
            $item->save();
        }
        $data = ModelsIngredientsCategory::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Katagori Bahan Telah Dihapus !",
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
        return view('livewire.superadmin.ingredients.ingredients-category',
            [
                'kategori' => ModelsIngredientsCategory::when(auth()->user()->akun_id, function ($query) {
                    $query->where('akun_id', auth()->user()->akun_id);
                })
                    ->search(trim($this->search))
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->whereNotIn('nama_kategori', ['Uncategorized'])
                    ->paginate($this->perPage),
                'kategori_a' => ModelsIngredientsCategory::when($this->member_id, function ($query) {
                    $query->where('akun_id', $this->member_id);
                })
                    ->search(trim($this->search))
                    ->orderBy($this->sortField, $this->sortAsc ? 'asc' : 'desc')
                    ->whereNotIn('nama_kategori', ['Uncategorized'])
                    ->paginate($this->perPage),
                'user' => User::get(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
