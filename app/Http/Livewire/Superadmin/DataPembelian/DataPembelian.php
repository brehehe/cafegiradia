<?php

namespace App\Http\Livewire\Superadmin\DataPembelian;

use App\Exports\DataPembelianExport;
use App\Models\Detailbuy;
use App\Models\Detailmenu;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class DataPembelian extends Component
{
    use WithPagination;
    public $from, $to, $view;

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            $this->from = auth()->user()->tanggal;
            $this->to = date('Y-m-d');
        } else {
            return abort(404);
        }

    }

    public function view($view)
    {
        $this->view = $view;
    }

    public function close()
    {
        $this->reset('view');
    }

    public function export()
    {
        return Excel::download(new DataPembelianExport($this->from, $this->to, auth()->user()->akun_id), $this->from . '-' . $this->to . '.xlsx');
    }

    public function render()
    {
        return view('livewire.superadmin.data-pembelian.data-pembelian',
            [
                'billing' => Detailbuy::whereBetween('tanggal1', [$this->from, $this->to])
                    ->where('akun_id', auth()->user()->akun_id)
                    ->orderBy('id', 'desc')
                    ->paginate('10'),
                'detail' => Detailmenu::where('detailbuy_id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'billing1' => Detailbuy::where('id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->first(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
