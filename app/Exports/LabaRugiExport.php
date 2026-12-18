<?php

namespace App\Exports;

use App\Models\Billing;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LabaRugiExport implements FromView, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $from, $to, $akun_id;

    public function __construct($from, $to, $akun_id)
    {
        $this->from = $from;
        $this->to = $to;
        $this->akun_id = $akun_id;
    }

    public function view(): View
    {
        return view('exports.labarugi', [
            'nominal' => Billing::where('akun_id', $this->akun_id)->whereBetween('tanggal1', [$this->from, $this->to])->sum('nominal'),
            'hpp' => Billing::where('akun_id', $this->akun_id)->whereBetween('tanggal1', [$this->from, $this->to])->sum('hpp'),
            'billing' => Billing::where('akun_id', $this->akun_id)->whereBetween('tanggal1', [$this->from, $this->to])->get(),
            'from' => $this->from,
            'to' => $this->to,
        ]);
    }
}
