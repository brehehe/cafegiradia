<?php

namespace App\Http\Livewire\Admin\Laporan;

use App\Models\Billing;
use App\Models\Customer;
use App\Models\Detailbilling;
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
        $data = Billing::where('akun_id', auth()->user()->akun_id)->find($id);
        $data->delete();
        Detailbilling::where('billing_id', $id)->delete();
        Customer::where('billing_id', $id)->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Transaksi Berhasil Dihapus !",
        ]);
    }

    public function close($id)
    {
        $this->reset('view');
    }

    public function render()
    {
        return view(
            'livewire.admin.laporan.detail',
            [
                'billing'   => Billing::where('tahun', $this->tahun)
                    ->where('bulan', $this->bulan)
                    ->where('hari', $this->hari)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->orderBy('id', 'asc')
                    ->paginate('10'),
                'detail'    => Detailbilling::where('billing_id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->get(),
                'billing1'  => Billing::where('id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->first(),
                'sum'       => Detailbilling::where('billing_id', $this->view)
                    ->where('akun_id', auth()->user()->akun_id)
                    ->sum('total')
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
