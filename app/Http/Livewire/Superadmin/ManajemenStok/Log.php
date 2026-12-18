<?php

namespace App\Http\Livewire\Superadmin\ManajemenStok;

use App\Models\Detailmenu;
use App\Models\Menu;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Log extends Component
{
    public $type, $log;
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search' => ['except' => '']];
    public $perPage = 10, $search;
    public $data_id, $stok;

    public function mount($type,$log)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->type = $type;
            $this->log = $log;
            if (is_numeric($this->type)) {
                $result = Menu::where('delete', '1')
                    ->find($type);
                $this->data_id = $result->id;
                $this->stok = $result->stok;
            }

        } else {
            return abort(404);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view(
            'livewire.superadmin.manajemen-stok.log',
            [
                'detail' => Detailmenu::search($this->search)
                    ->where('menu_id', $this->type)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
