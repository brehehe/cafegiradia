<?php

namespace App\Http\Livewire\Admin\LapPembelian;

use App\Exports\PembelianDayExport;
use App\Models\Detailbuy;
use Asantibanez\LivewireCharts\Models\LineChartModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class Bulan extends Component
{
    use WithPagination;
    public $tahun, $bulan;
    public $year, $month, $hari;

    public function mount($tahun, $bulan)
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $this->tahun = $tahun;
            $this->bulan = $bulan;
        }
    }

    public function export($year, $mont, $hari)
    {
        $this->year = $year;
        $this->mont = $mont;
        $this->hari = $hari;
        return Excel::download(new PembelianDayExport($this->year, $this->mont, $this->hari, auth()->user()->akun_id), 'PembelianBarang' . $year . '-' . $mont . '-' . $hari . '.xlsx');
    }

    public function render()
    {
        $billing = Detailbuy::select(DB::raw('hari as year'), DB::raw('count(hari) as total'))
            ->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)
            ->where('tahun', $this->tahun)
            ->where('bulan', $this->bulan)
            ->get();

        $chart = (new LineChartModel());
        foreach ($billing as $key) {
            $chart->addPoint($key->year . ' - ' . $this->bulan . ' - ' . $this->tahun, $key->total);
        }

        $chart
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)
            ->setTitle('Grafik Transaksi Pembelian');

        $keuntungan = Detailbuy::select(DB::raw('hari as year'), DB::raw('sum(pengeluran) as total'))
            ->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)
            ->where('tahun', $this->tahun)
            ->where('bulan', $this->bulan)
            ->get();

        $sum = (new LineChartModel());
        foreach ($keuntungan as $key) {
            $sum->addPoint($key->year . ' - ' . $this->bulan . ' - ' . $this->tahun, $key->total);
        }

        $sum
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Total Pembelian');

        return view(
            'livewire.admin.lap-pembelian.bulan',
            [
                'billing' => Detailbuy::select(DB::raw('hari as year'), DB::raw('sum(pengeluran) as pengeluran'), DB::raw('count(tahun) as total'))
                    ->groupBy('year')
                    ->where('tahun', $this->tahun)
                    ->where('bulan', $this->bulan)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate(10)
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content')
            ->with([
                'chart'                 => $chart,
                'sum'                   => $sum,
            ]);
    }
}
