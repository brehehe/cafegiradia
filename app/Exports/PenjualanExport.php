<?php

namespace App\Exports;

use App\Models\DetailBilling;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PenjualanExport implements FromView, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $data_id, $from, $to, $akun_id;

    public function __construct($data_id, $from, $to, $akun_id)
    {
        $this->data_id = $data_id;
        $this->from = $from;
        $this->to = $to;
        $this->akun_id = $akun_id;
    }

    public function view(): View
    {
        return view('exports.transaksi', [
            'transaksi' => DetailBilling::whereBetween('tanggal', [$this->from, $this->to])
                ->where('akun_id', $this->akun_id)->where('menu_id', $this->data_id)->get(),
            'from' => $this->from,
            'to' => $this->to,
            'jumlah' => Detailbilling::whereBetween('tanggal', [$this->from, $this->to])
                ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)
                ->sum('jumlah'),
            'total' => Detailbilling::whereBetween('tanggal', [$this->from, $this->to])
                ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)
                ->sum('total'),
            'hpp' => Detailbilling::whereBetween('tanggal', [$this->from, $this->to])
                ->where('akun_id', auth()->user()->akun_id)->where('menu_id', $this->data_id)
                ->sum('hpp'),
        ]);
    }
}
