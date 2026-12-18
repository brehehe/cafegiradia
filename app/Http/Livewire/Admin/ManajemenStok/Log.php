<?php

namespace App\Http\Livewire\Admin\ManajemenStok;

use App\Models\Detailmenu;
use App\Models\Menu;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Log extends Component
{
    public $type;
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $data_id, $stok;

    public function mount($type)
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $this->type = $type;
            if (is_numeric($this->type)) {
                $result                 = Menu::where('akun_id', auth()->user()->akun_id)
                ->where('delete','1')
                ->find($type);
                $this->data_id          = $result->id;
                $this->stok             = $result->stok;
            }
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view(
            'livewire.admin.manajemen-stok.log',
            [
                'detail' => Detailmenu::search($this->search)
                    ->where('menu_id', $this->type)
                    ->orderBy('id', 'desc')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
