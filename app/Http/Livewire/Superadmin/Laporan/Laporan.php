<?php

namespace App\Http\Livewire\Superadmin\Laporan;

use App\Exports\BillingExport;
use App\Models\Billing;
use App\Models\Detailbilling;
use App\Models\Menu;
use App\Models\Transaction;
use Asantibanez\LivewireCharts\Models\AreaChartModel;
use Asantibanez\LivewireCharts\Models\ColumnChartModel;
use Asantibanez\LivewireCharts\Models\LineChartModel;
use Asantibanez\LivewireCharts\Models\PieChartModel;
use Faker\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class Laporan extends Component
{
    use WithPagination;
    public $year, $ip;

    public function export($year)
    {
        $this->year = $year;


        return Excel::download(new BillingExport($this->year, auth()->user()->akun_id), 'transaksi' . $year . '.xlsx');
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
        $billing = Billing::select(DB::raw('tahun as year'), DB::raw('count(tahun) as total'))
            ->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $chart = (new ColumnChartModel());
        foreach ($billing as $item) {
            $chart->addColumn($item->year, $item->total, $faker->hexColor());
        }

        $chart
            ->withoutLegend()
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Transaksi');

        $detail = Detailbilling::where('akun_id', auth()->user()->akun_id)->get();

        foreach ($detail as $value) {
        }

        $keuntungan = Billing::select(DB::raw('tahun as year'), DB::raw('sum(keuntungan) as total'))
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
            ->setAnimated(true)->setTitle('Grafik Keuntungan');

        $penghasilan = Billing::select(DB::raw('tahun as year'), DB::raw('sum(penghasilan) as total'))
            ->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $hasil = (new lineChartModel());
        foreach ($penghasilan as $key) {
            if ($key->date == date('Y')) {
                $hasil->addMarker(7, $key->total);
            }
            $hasil->addPoint($key->year, $key->total);
        }

        $hasil
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Penghasilan');

        return view(
            'livewire.superadmin.laporan.laporan',
            [
                'billing' => Billing::select(DB::raw('tahun as year'), DB::raw('sum(keuntungan) as total'), DB::raw('count(tahun) as tahun'), DB::raw('sum(penghasilan) as hasil'))
                    ->groupBy('year')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->paginate(10)
            ]
        )
            ->extends('layouts.sadmin.app')
            ->section('content')
            ->with([
                'chart'                 => $chart,
                'sum'                   => $sum,
                'hasil'                 => $hasil,
            ]);
    }
}
