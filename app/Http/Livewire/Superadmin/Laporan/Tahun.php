<?php

namespace App\Http\Livewire\Superadmin\Laporan;

use App\Exports\MonthExport;
use App\Models\Billing;
use Asantibanez\LivewireCharts\Models\ColumnChartModel;
use Asantibanez\LivewireCharts\Models\LineChartModel;
use Faker\Factory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class Tahun extends Component
{
    use WithPagination;
    public $tahun, $year, $bulan;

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
        return Excel::download(new MonthExport($this->year, $this->bulan, auth()->user()->akun_id), 'transaksi' . $year . '-' . $bulan . '.xlsx');
    }

    public function render()
    {
        $faker = Factory::create();
        $billing = Billing::select(DB::raw('bulan as year'), DB::raw('count(bulan) as total'))
            ->groupBy('year')
            ->where('tahun', $this->tahun)
            ->orderBy('bulan', 'asc')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $keuntungan = Billing::select(DB::raw('bulan as year'), DB::raw('sum(keuntungan) as total'))
            ->groupBy('year')
            ->where('tahun', $this->tahun)
            ->orderBy('year', 'asc')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $penghasilan = Billing::select(DB::raw('bulan as year'), DB::raw('sum(penghasilan) as total'))
            ->groupBy('year')
            ->where('tahun', $this->tahun)
            ->orderBy('year', 'asc')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $chart = (new ColumnChartModel());
        foreach ($billing as $item) {
            $chart->addColumn($item->year . ' - ' . $this->tahun, $item->total, $faker->hexColor());
        }

        $chart
            ->withoutLegend()
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Transaksi');

        $keuntungan = Billing::select(DB::raw('bulan as year'), DB::raw('sum(keuntungan) as total'))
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
            ->setAnimated(true)->setTitle('Grafik Keuntungan');

        $hasil = (new LineChartModel());
        foreach ($penghasilan as $key) {
            $hasil->addPoint($key->year . ' - ' . $this->tahun, $key->total);
        }

        $hasil
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Penghasilan');

        return view(
            'livewire.superadmin.laporan.tahun',
            [
                'billing' => Billing::select(DB::raw('bulan as year'), DB::raw('sum(keuntungan) as total'), DB::raw('count(bulan) as tahun'), DB::raw('sum(penghasilan) as hasil'))
                    ->groupBy('year')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->where('tahun', $this->tahun)
                    ->paginate(10),
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content')
            ->with([
                'chart' => $chart,
                'sum' => $sum,
                'hasil' => $hasil,
            ]);
    }
}
