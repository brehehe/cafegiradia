<?php

namespace App\Http\Livewire\Admin\Laporan;

use App\Exports\DayExport;
use App\Models\Billing;
use App\Models\Detailbilling;
use Asantibanez\LivewireCharts\Models\ColumnChartModel;
use Asantibanez\LivewireCharts\Models\LineChartModel;
use Faker\Factory;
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
        return Excel::download(new DayExport($this->year, $this->mont, $this->hari, auth()->user()->akun_id), 'transaksi' . $year . '-' . $mont . '-' . $hari . '.xlsx');
    }

    public function render()
    {
        $faker = Factory::create();
        $billing = Billing::select(DB::raw('hari as year'), DB::raw('count(hari) as total'))
            ->groupBy('year')
            ->where('tahun', $this->tahun)
            ->where('bulan', $this->bulan)
            ->orderBy('year', 'asc')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $chart = (new ColumnChartModel());
        foreach ($billing as $key) {
            if ($this->bulan == 1) {
                $chart->addColumn($key->year . ' Januari ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 2) {
                $chart->addColumn($key->year . ' Februari ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 3) {
                $chart->addColumn($key->year . ' Maret ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 4) {
                $chart->addColumn($key->year . ' April ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 5) {
                $chart->addColumn($key->year . ' Mei ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 6) {
                $chart->addColumn($key->year . ' Juni ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 7) {
                $chart->addColumn($key->year . ' Juli ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 8) {
                $chart->addColumn($key->year . ' Agustus ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 9) {
                $chart->addColumn($key->year . ' September ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 10) {
                $chart->addColumn($key->year . ' Oktober ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 11) {
                $chart->addColumn($key->year . ' November ' . $this->tahun, $key->total, $faker->hexColor());
            } elseif ($this->bulan == 12) {
                $chart->addColumn($key->year . ' Desember ' . $this->tahun, $key->total, $faker->hexColor());
            }
        }

        $chart
            ->withoutLegend()
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Transaksi');

        $detail = Detailbilling::where('akun_id', auth()->user()->akun_id)->get();

        foreach ($detail as $value) {
        }

        $keuntungan = Billing::select(DB::raw('hari as year'), DB::raw('sum(keuntungan) as total'))
            ->groupBy('year')
            ->where('tahun', $this->tahun)
            ->where('bulan', $this->bulan)
            ->orderBy('year', 'asc')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $sum = (new LineChartModel());
        foreach ($keuntungan as $key) {
            if ($this->bulan == 1) {
                $sum->addPoint($key->year . ' Januari ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 2) {
                $sum->addPoint($key->year . ' Februari ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 3) {
                $sum->addPoint($key->year . ' Maret ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 4) {
                $sum->addPoint($key->year . ' April ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 5) {
                $sum->addPoint($key->year . ' Mei ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 6) {
                $sum->addPoint($key->year . ' Juni ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 7) {
                $sum->addPoint($key->year . ' Juli ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 8) {
                $sum->addPoint($key->year . ' Agustus ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 9) {
                $sum->addPoint($key->year . ' September ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 10) {
                $sum->addPoint($key->year . ' Oktober ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 11) {
                $sum->addPoint($key->year . ' November ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 12) {
                $sum->addPoint($key->year . ' Desember ' . $this->tahun, $key->total);
            }
        }

        $sum
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Keuntungan');

        $penghasilan = Billing::select(DB::raw('hari as year'), DB::raw('sum(penghasilan) as total'))
            ->groupBy('year')
            ->where('tahun', $this->tahun)
            ->where('bulan', $this->bulan)
            ->orderBy('year', 'asc')
            ->where('akun_id', auth()->user()->akun_id)
            ->get();

        $hasil = (new LineChartModel());
        foreach ($penghasilan as $key) {
            if ($this->bulan == 1) {
                $hasil->addPoint($key->year . ' Januari ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 2) {
                $hasil->addPoint($key->year . ' Februari ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 3) {
                $hasil->addPoint($key->year . ' Maret ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 4) {
                $hasil->addPoint($key->year . ' April ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 5) {
                $hasil->addPoint($key->year . ' Mei ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 6) {
                $hasil->addPoint($key->year . ' Juni ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 7) {
                $hasil->addPoint($key->year . ' Juli ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 8) {
                $hasil->addPoint($key->year . ' Agustus ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 9) {
                $hasil->addPoint($key->year . ' September ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 10) {
                $hasil->addPoint($key->year . ' Oktober ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 11) {
                $hasil->addPoint($key->year . ' November ' . $this->tahun, $key->total);
            } elseif ($this->bulan == 12) {
                $hasil->addPoint($key->year . ' Desember ' . $this->tahun, $key->total);
            }
        }

        $hasil
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Penghasilan');

        return view(
            'livewire.admin.laporan.bulan',
            [
                'billing' => Billing::select(DB::raw('hari as year'), DB::raw('sum(keuntungan) as total'), DB::raw('count(hari) as tahun'), DB::raw('sum(penghasilan) as hasil'))
                    ->groupBy('year')
                    ->where('akun_id', auth()->user()->akun_id)
                    ->where('tahun', $this->tahun)
                    ->where('bulan', $this->bulan)
                    ->paginate(10),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content')->with([
            'chart' => $chart,
            'sum' => $sum,
            'hasil' => $hasil,
        ]);
    }
}
