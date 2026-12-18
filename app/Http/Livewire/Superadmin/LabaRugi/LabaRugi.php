<?php

namespace App\Http\Livewire\Superadmin\LabaRugi;

use App\Exports\LabaRugiExport;
use App\Models\Billing;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class LabaRugi extends Component
{
    use WithPagination;
    public $tanggal = '';

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            $this->from = auth()->user()->tanggal;
            $this->to = date('Y-m-d');
        } else {
            return abort(404);
        }
    }

    public function export()
    {

        return Excel::download(new LabaRugiExport($this->from, $this->to, auth()->user()->akun_id), $this->from . '-' . $this->to . '.xlsx');
    }

    public function render()
    {
        return view(
            'livewire.superadmin.laba-rugi.laba-rugi',
            [
                'nominal' => Billing::where('akun_id', auth()->user()->akun_id)->whereBetween('tanggal1', [$this->from, $this->to])->sum('nominal'),
                'hpp' => Billing::where('akun_id', auth()->user()->akun_id)->whereBetween('tanggal1', [$this->from, $this->to])->sum('hpp'),
                'billing' => Billing::where('akun_id', auth()->user()->akun_id)->whereBetween('tanggal1', [$this->from, $this->to])->get(),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
