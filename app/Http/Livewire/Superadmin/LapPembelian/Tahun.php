<?php

namespace App\Http\Livewire\Superadmin\LapPembelian;

use App\Exports\PembelianMonthExport;
use App\Models\Detailbuy;
use Asantibanez\LivewireCharts\Models\LineChartModel;
use Faker\Factory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class Tahun extends Component
{
    use WithPagination;
    public $tahun;
    public $year, $bulan;

    public function mount($tahun)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->tahun = $tahun;
        } else {
            return abort(404);
        }
    }

    public function export($year, $bulan)
    {
        $this->year = $year;
        $this->bulan = $bulan;
        return Excel::download(new PembelianMonthExport($this->year, $this->bulan, auth()->user()->akun_id), 'PembelianBarang' . $year . '-' . $bulan . '.xlsx');
    }

    public function render()
    {
        $faker = Factory::create();
        $billing = Detailbuy::select(DB::raw('bulan as year'), DB::raw('count(bulan) as total'))
            ->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)
            ->where('tahun', $this->tahun)
            ->get();

        $chart = (new LineChartModel());
        foreach ($billing as $key) {
            $chart->addPoint($key->year . ' - ' . $this->tahun, $key->total);
        }

        $chart
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)
            ->setTitle('Grafik Transaksi Pembelian');

        $keuntungan = Detailbuy::select(DB::raw('bulan as year'), DB::raw('sum(pengeluran) as total'))
            ->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)
            ->where('tahun', $this->tahun)
            ->get();

        $sum = (new LineChartModel());
        foreach ($keuntungan as $key) {
            $sum->addPoint($key->year . ' - ' . $this->tahun, $key->total);
        }

        $sum
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Total Pembelian');

        return view(
            'livewire.superadmin.lap-pembelian.tahun',
            [
                'billing' => Detailbuy::select(DB::raw('bulan as year'), DB::raw('sum(pengeluran) as pengeluran'), DB::raw('count(tahun) as total'))
                    ->groupBy('year')
                    ->where('tahun', $this->tahun)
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
