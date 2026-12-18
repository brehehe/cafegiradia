<?php

namespace App\Http\Livewire\Admin\PenjualanBarang;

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
            return abort(404);
        } else {
            $this->to = date($this->from, strtotime('Y-m-d'));
        }
    }
    public function render()
    {
        return view(
            'livewire.admin.penjualan-barang.penjualan-barang',
            [
                'billing'   => Detailbilling::select(DB::raw('menu_id'), DB::raw('count(jumlah) as total'), DB::raw('sum(total) as pendapatan')
                , DB::raw('sum(hpp) as keuntungan'))
                    ->groupBy('menu_id')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate(10)
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
