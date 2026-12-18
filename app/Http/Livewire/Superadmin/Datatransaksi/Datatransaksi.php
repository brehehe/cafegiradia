<?php

namespace App\Http\Livewire\Superadmin\Datatransaksi;

use App\Exports\DataExport;
use App\Models\Billing;
use App\Models\Detailbilling;
use Illuminate\Support\Facades\Date;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class Datatransaksi extends Component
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
        return Excel::download(new DataExport($this->from, $this->to, auth()->user()->akun_id), $this->from . '-' . $this->to . '.xlsx');
    }

    public function render()
    {
        return view(
            'livewire.superadmin.datatransaksi.datatransaksi',
            [
                'billing' => Billing::whereBetween('tanggal1', [$this->from, $this->to])
                    ->where('akun_id', auth()->user()->akun_id)
                    ->orderBy('id', 'desc')
                    ->paginate('10'),
                'detail' => Detailbilling::where('billing_id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'billing1' => Billing::where('id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->first(),
                'sum' => Detailbilling::where('billing_id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->sum('total'),
            ]

        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
