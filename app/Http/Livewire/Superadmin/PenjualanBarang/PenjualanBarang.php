<?php

namespace App\Http\Livewire\Superadmin\PenjualanBarang;

use App\Models\Billing;
use App\Models\Detailbilling;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class PenjualanBarang extends Component
{
    use WithPagination;
    public $from, $to;
    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {
            $this->to = date($this->from, strtotime('Y-m-d'));
        } else {
            return abort(404);
        }
    }
    public function render()
    {
        return view(
            'livewire.superadmin.penjualan-barang.penjualan-barang',
            [
                'billing'   => Detailbilling::select(DB::raw('menu_id'), DB::raw('count(jumlah) as total'), DB::raw('sum(total) as pendapatan')
                , DB::raw('sum(hpp) as keuntungan'))
                    ->groupBy('menu_id')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate(10)
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
