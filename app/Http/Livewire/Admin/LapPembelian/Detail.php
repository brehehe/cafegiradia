<?php

namespace App\Http\Livewire\Admin\LapPembelian;

use App\Models\Detailbuy;
use App\Models\Detailmenu;
use Livewire\Component;
use Livewire\WithPagination;

class Detail extends Component
{
    use WithPagination;
    public $tahun, $bulan, $hari;
    public $view;

    public function mount($tahun, $bulan, $hari)
    {
        if (auth()->user()->role == 'super_admin') {
            return abort(404);
        } else {
            $this->tahun    = $tahun;
            $this->bulan    = $bulan;
            $this->hari     = $hari;
        }
    }

    public function view($view)
    {
        $this->view         = $view;
    }

    public function modal()
    {
    }

    public function delete($id)
    {
        $data = Detailbuy::where('akun_id', auth()->user()->akun_id)->find($id);
        $menu = DetailMenu::where('akun_id', auth()->user()->akun_id)->where('detailbuy_id', $data->id)->first();
        $menu->detailbuy_id = null;
        $menu->save();
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Transaksi Berhasil Dihapus !",
        ]);
    }

    public function close($id)
    {
        $this   ->reset('view');
    }

    public function render()
    {
        return view(
            'livewire.admin.lap-pembelian.detail',
            [
                'billing'   => Detailbuy::where('tahun', $this->tahun)
                    ->where('bulan', $this->bulan)
                    ->where('hari', $this->hari)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->orderBy('id', 'asc')
                    ->paginate('10'),
                'detail'    => Detailmenu::where('detailbuy_id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'billing1'  => Detailbuy::where('id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->first(),
                'pengeluran'       => Detailmenu::where('detailbuy_id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->sum('pengeluran')
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
