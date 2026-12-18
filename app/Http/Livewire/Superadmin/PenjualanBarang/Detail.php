<?php

namespace App\Http\Livewire\Superadmin\PenjualanBarang;

use App\Exports\PenjualanExport;
use App\Exports\UsersExport;
use App\Models\Detailbilling;
use Asantibanez\LivewireCharts\Models\LineChartModel;
use Faker\Factory;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class Detail extends Component
{
    use WithPagination;
    public $data_id;
    public $from, $to;
    public $tanggal;

    public function mount($id)
    {
        if (auth()->user()->role == 'super_admin') {
            $this->data_id = $id;
            $this->from = auth()->user()->tanggal;
            $this->to = date('Y-m-d');
        } else {
            return abort(404);
        }
    }

    public function export()
    {
        return Excel::download(new PenjualanExport($this->data_id, $this->from, $this->to, auth()->user()->akun_id), $this->from . '-' . $this->to . '.xlsx');
    }

    public function export_tanggal($tanggal)
    {
        $year     = substr($tanggal,0,4);
        $month    = substr($tanggal,-4,2);
        $day      = substr($tanggal,-2,2);
        $this->tanggal = $year.'-'.$month.'-'.$day;

        return Excel::download(new UsersExport($this->data_id, $this->tanggal, auth()->user()->akun_id), $this->tanggal.'.xlsx');
    }

    public function render()
    {
        $faker = Factory::create();
        $billing = Detailbilling::select(DB::raw('tanggal as year'), DB::raw('count(tanggal) as total'))->whereBetween('tanggal', [$this->from, $this->to])->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)->get();

        $chart = (new LineChartModel());
        foreach ($billing as $item) {
            $chart->addPoint($item->year, $item->total);
        }

        $chart
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Transaksi');

        $keuntungan = DetailBilling::select(DB::raw('tanggal as year'), DB::raw('sum(hpp) as total'))->whereBetween('tanggal', [$this->from, $this->to])->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)->get();

        $sum = (new LineChartModel());
        foreach ($keuntungan as $key) {
            $sum->addPoint($item->year, $key->total - $key->hpp);
        }

        $sum
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Keuntungan');

        $penghasilan = DetailBilling::select(DB::raw('tanggal as year'), DB::raw('sum(total) as total'))->whereBetween('tanggal', [$this->from, $this->to])->groupBy('year')
            ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)->get();

        $hasil = (new lineChartModel());
        foreach ($penghasilan as $key) {
            $hasil->addPoint($key->year, $key->total);
        }

        $hasil
            ->withoutLegend()
            ->setSmoothCurve()
            ->withOnPointClickEvent('onPointClick')
            ->withDataLabels()
            ->setAnimated(true)->setTitle('Grafik Penghasilan');

        return view(
            'livewire.superadmin.penjualan-barang.detail',
            [
                'billing' => Detailbilling::select(DB::raw('tanggal'), DB::raw('count(jumlah) as jumlah'), DB::raw('sum(total) as total'), DB::raw('sum(hpp) as hpp'))->whereBetween('tanggal', [$this->from, $this->to])->groupBy('tanggal')
                    ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)->paginate(10),
                'jumlah' => Detailbilling::whereBetween('tanggal', [$this->from, $this->to])
                    ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)
                    ->count('jumlah'),
                'total' => Detailbilling::whereBetween('tanggal', [$this->from, $this->to])
                    ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)
                    ->sum('total'),
                'hpp' => Detailbilling::whereBetween('tanggal', [$this->from, $this->to])
                    ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)
                    ->sum('hpp'),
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
