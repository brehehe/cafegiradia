<?php

namespace App\Http\Livewire\Admin\Datatransaksi;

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
            return abort(404);
        } else {
            $this->from = auth()->user()->tanggal;
            $this->to = date('Y-m-d');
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
            'livewire.admin.datatransaksi.datatransaksi',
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
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
