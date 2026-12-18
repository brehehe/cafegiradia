<?php

namespace App\Exports;

use App\Models\DetailBilling;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class UsersExport implements FromView, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $data_id, $year, $akun_id;

    public function __construct($data_id, $year, $akun_id)
    {
        $this->data_id = $data_id;
        $this->year = $year;
        $this->akun_id = $akun_id;
    }

    public function view(): View
    {
        return view('exports.transaksi', [
            'transaksi' => DetailBilling::where('tanggal', $this->year)
                ->where('akun_id', $this->akun_id)->where('menu_id', $this->data_id)->get(),
            'year' => $this->year,
            'jumlah' => Detailbilling::where('tanggal', $this->year)
                ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)
                ->sum('jumlah'),
            'total' => Detailbilling::where('tanggal', $this->year)
                ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)
                ->sum('total'),
            'hpp' => Detailbilling::where('tanggal', $this->year)
                ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)
                ->sum('hpp'),
        ]);
    }
}
