<?php

namespace App\Http\Livewire\Admin\ArusStok;

use App\Exports\ArusStokExport;
use App\Models\Detailmenu;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class ArusStok extends Component
{
    use WithPagination;
    public $tanggal1;

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $this->from = auth()->user()->tanggal;
            $this->to = date('Y-m-d');
        }
    }

    public function export()
    {

        return Excel::download(new ArusStokExport($this->from, $this->to, auth()->user()->akun_id), $this->from . '-' . $this->to . '.xlsx');
    }

    public function render()
    {
        return view(
            'livewire.admin.arus-stok.arus-stok',
            [
                'detail' => Detailmenu::select(DB::raw('menu_id'), DB::raw('sum(masuk) as masuk'), DB::raw('sum(kurang) as kurang'))
                    ->groupBy('menu_id')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->whereBetween('tanggal1', [$this->from, $this->to])
                    ->paginate(10),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
