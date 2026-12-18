<?php

namespace App\Http\Livewire\Superadmin\LapPembelian;

use App\Exports\PembelianYearExport;
use App\Models\Detailbuy;
use Asantibanez\LivewireCharts\Models\LineChartModel;
use Faker\Factory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class LapPembelian extends Component
{
    use WithPagination;

    public function export($year)
    {
        $this->year = $year;
        return Excel::download(new PembelianYearExport($this->year, auth()->user()->akun_id), 'Pembelian Barang' . $year . '.xlsx');
    }

    public function mount()
    {
        if (auth()->user()->role == 'super_admin') {

        } else {
            return abort(404);
        }
    }

    public function render()
    {
        $faker = Factory::create();
        $billing = Detailbuy::select(DB::raw('tahun as year'), DB::raw('count(tahun) as total'))
            ->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $chart = (new LineChartModel());
        foreach ($billing as $key) {
            $chart->addPoint($key->year, $key->total);
        }

        $chart
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)
            ->setTitle('Grafik Transaksi Pembelian');

        $keuntungan = Detailbuy::select(DB::raw('tahun as year'), DB::raw('sum(pengeluran) as total'))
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
            ->setAnimated(true)->setTitle('Grafik Total Pembelian');

        return view(
            'livewire.superadmin.lap-pembelian.lap-pembelian',
            [
                'billing' => Detailbuy::select(DB::raw('tahun as year'), DB::raw('sum(pengeluran) as pengeluran'), DB::raw('count(tahun) as total'))
                    ->groupBy('year')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate(10),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content')
            ->with([
                'chart' => $chart,
                'sum' => $sum,
            ]);
    }
}
