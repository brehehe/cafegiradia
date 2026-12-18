<?php

namespace App\Http\Livewire\Admin\LabaRugi;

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
            return abort(404);
        } else {
            $this->from = auth()->user()->tanggal;
            $this->to = date('Y-m-d');
        }
    }

    public function export()
    {

        return Excel::download(new LabaRugiExport($this->from, $this->to, auth()->user()->akun_id), $this->from . '-' . $this->to . '.xlsx');
    }

    public function render()
    {
        return view(
            'livewire.admin.laba-rugi.laba-rugi',
            [
                'nominal' => Billing::where('akun_id', auth()->user()->akun_id)->whereBetween('tanggal1', [$this->from, $this->to])->sum('nominal'),
                'hpp' => Billing::where('akun_id', auth()->user()->akun_id)->whereBetween('tanggal1', [$this->from, $this->to])->sum('hpp'),
                'billing' => Billing::where('akun_id', auth()->user()->akun_id)->whereBetween('tanggal1', [$this->from, $this->to])->get(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
