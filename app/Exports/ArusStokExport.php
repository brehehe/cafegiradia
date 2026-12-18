<?php

namespace App\Exports;

use App\Models\Detailmenu;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ArusStokExport implements FromView, ShouldAutoSize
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
        return view('exports.arusstok', [
            'billing' => Detailmenu::Where('detailmenus.akun_id', $this->akun_id)
                ->select('menus.*   ')
                ->selectRaw("SUM(detailmenus.masuk) as masuk")
                ->join('menus', 'menus.id', '=', 'detailmenus.menu_id')
                ->selectRaw("SUM(detailmenus.kurang) as kurang")
                ->whereBetween('detailmenus.tanggal1', [$this->from, $this->to])
                ->groupBy('detailmenus.menu_id')->get(),
            'from' => $this->from,
            'to' => $this->to,
        ]);
    }
}
