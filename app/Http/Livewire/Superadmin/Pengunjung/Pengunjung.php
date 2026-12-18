<?php

namespace App\Http\Livewire\Superadmin\Pengunjung;

use App\Models\Billing;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Pengunjung extends Component
{
    use WithPagination;
    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {

        } else {
            return abort(404);
        }
    }

    public function render()
    {
        return view(
            'livewire.superadmin.pengunjung.pengunjung',
            [
                'billing' => Billing::select(DB::raw('jam as year'), DB::raw('sum(keuntungan) as total'), DB::raw('count(jam) as jam'), DB::raw('sum(penghasilan) as hasil'))
                    ->groupBy('year')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->orderBy('jam','desc')
                    ->paginate(10),
            ]

        )
            ->extends('layouts.sadmin.app')
            ->section('content');
    }
}
