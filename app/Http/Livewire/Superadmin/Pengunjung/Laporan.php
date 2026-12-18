<?php

namespace App\Http\Livewire\Superadmin\Pengunjung;

use App\Models\Billing;
use App\Models\User;
use Asantibanez\LivewireCharts\Models\LineChartModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Laporan extends Component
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
        $keuntungan = Billing::select(DB::raw('tahun as year'), DB::raw('count(tahun) as total'))
            ->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $sum = (new lineChartModel());
        foreach ($keuntungan as $key) {
            $sum->addPoint($key->year, $key->total);
        }

        $sum
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Pengunjung');

        return view(
            'livewire.superadmin.pengunjung.laporan',
            [
                'billing' => Billing::select(DB::raw('tahun as year'), DB::raw('sum(keuntungan) as total'), DB::raw('count(tahun) as tahun'), DB::raw('sum(penghasilan) as hasil'))
                    ->groupBy('year')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate(10),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content')
            ->with([
                'sum' => $sum,
            ]);
    }
}
