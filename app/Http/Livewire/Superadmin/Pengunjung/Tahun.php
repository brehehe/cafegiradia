<?php

namespace App\Http\Livewire\Superadmin\Pengunjung;

use App\Models\Billing;
use App\Models\Detailbilling;
use Asantibanez\LivewireCharts\Models\ColumnChartModel;
use Asantibanez\LivewireCharts\Models\LineChartModel;
use Faker\Factory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Tahun extends Component
{
    use WithPagination;
    public $tahun;
    public function mount($tahun)
    {

        if (auth()->user()->role == 'super_admin') {
            $this->tahun = $tahun;

        } else {
            return abort(404);
        }
    }

    public function render()
    {
        $keuntungan = Billing::select(DB::raw('bulan as year'), DB::raw('count(bulan) as total'))
            ->groupBy('year')
            ->where('tahun', $this->tahun)
            ->orderBy('year', 'asc')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $sum = (new lineChartModel());
        foreach ($keuntungan as $key) {
            $sum->addPoint($key->year . ' - ' . $this->tahun, $key->total);
        }

        $sum
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Pengunjung Per Bulan');

        return view(
            'livewire.superadmin.pengunjung.tahun',
            [
                'billing' => Billing::select(DB::raw('bulan as year'), DB::raw('sum(keuntungan) as total'), DB::raw('count(bulan) as tahun'), DB::raw('sum(penghasilan) as hasil'))
                    ->groupBy('year')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->where('tahun', $this->tahun)
                    ->paginate(10)
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content')
            ->with([
                'sum'                   => $sum,
            ]);
    }
}
