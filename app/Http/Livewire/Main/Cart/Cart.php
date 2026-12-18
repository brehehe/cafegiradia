<?php

namespace App\Http\Livewire\Main\Cart;

use App\Models\DetailTopping;
use App\Models\Discount;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Tax;
use App\Models\Topping;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;

class Cart extends Component
{
    public $type;

    public $sum;
    public $kurang, $tambah;
    public $data_id, $nama_menu, $transaksi_id, $harga_jual, $stok, $voucher_id;

    public $nominal = 0, $discount_id, $tax_id = 0, $menu_id;

    public $name_diskon, $jumlah_diskon, $type_diskon = 1, $nama_pembeli, $table_id = 0, $email, $harga_beli, $hpp, $jumlah, $voucher;

    public $akun_id, $rand, $bil_id, $bill, $deskripsi;

    public function mount($type)
    {
        $this->type = $type;
        $data = User::where('akun_id', $this->type)->first();

        if (empty($data)) {
            return abort(404);
        } else {
            session()->put('type', $data->akun_id);
            if (session()->has('rand')) {

            } else {
                session()->put('rand', Str::random(9));
            }
        }
    }

    public function deskripsi($data_id)
    {
        $this->bil_id = $data_id;
        $this->bill = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->find($this->bil_id);
        $bill = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->find($this->bil_id);
        $this->deskripsi = $bill->catatan;
    }

    public function cekVoucher()
    {
        $discount = Discount::where('akun_id', $this->type)->where('kode', $this->voucher)->first();
        if ($discount) {
            dd($discount);
        }
    }

    public function kurang($kurang, $id)
    {
        $this->kurang = $kurang;
        $data = Menu::where('akun_id', $this->type)->find($id);
        $this->data_id = $data->id;
        $this->nama_menu = $data->nama_menu;
        $this->harga_jual = $data->harga_jual;
        $this->harga_beli = $data->harga_beli;
        $this->stok = $data->stok;

        $transaksi = Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->where('menu_id', $id)->first();
        if (!empty($transaksi)) {
            $this->transaksi_id = $transaksi->id;
            $this->jumlah = $transaksi->jumlah;
        } elseif (empty($transaksi)) {
            $this->jumlah = '0';
        }

        $total = $this->jumlah - $this->kurang;

        if ($this->jumlah <= 0) {
            $data = Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->find($this->transaksi_id);
            if (!empty($data)) {
                $data->delete();
            }
        } elseif ($this->jumlah > 0) {
            Transaction::updateOrCreate(
                [
                    'id' => $this->transaksi_id,
                    'menu_id' => $this->data_id,
                    'akun_id' => $this->type,
                    'rand' => session()->get('rand'),
                ],
                [
                    'jumlah' => $total,
                    'total' => $total * $this->harga_jual,
                    'hpp' => $total * $this->harga_beli,
                    'menu_id' => $this->data_id,
                    'rand' => session()->get('rand'),
                ]
            );
        }

        $this->reset('kurang');
        $this->emit('pembelianUpdated');
    }

    protected $messages = [
        'deskripsi.required' => 'Harap Isi Catatan !',
    ];

    public function simpan($id)
    {
        $this->validate([
            'deskripsi' => 'required',
        ]);

        $data = Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->find($id);
        $data->catatan = $this->deskripsi;
        $data->save();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Berhasil Memberi Catatan",
        ]);

        $this->emit('pembelianUpdated');
        $this->reset('bill', 'bil_id', 'deskripsi');
    }

    public function cancel($id)
    {
        # code...
        $this->reset('bill', 'bil_id', 'deskripsi');
    }

    public function tambah($tambah, $id)
    {
        $this->tambah = $tambah;
        $data = Menu::where('akun_id', $this->type)->find($id);
        $this->data_id = $data->id;
        $this->nama_menu = $data->nama_menu;
        $this->harga_jual = $data->harga_jual;
        $this->harga_beli = $data->harga_beli;
        $this->stok = $data->stok;

        $transaksi = Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->where('menu_id', $id)->first();
        if (!empty($transaksi)) {
            $this->transaksi_id = $transaksi->id;
            $this->jumlah = $transaksi->jumlah;
        } elseif (empty($transaksi)) {
            $this->jumlah = '0';
        }

        $total = $this->tambah + $this->jumlah;

        if ($this->stok >= $this->jumlah) {
            Transaction::updateOrCreate(
                [
                    'id' => $this->transaksi_id,
                    'menu_id' => $this->data_id,
                    'akun_id' => $this->type,
                    'rand' => session()->get('rand'),
                ],
                [
                    'jumlah' => $total,
                    'total' => $total * $this->harga_jual,
                    'hpp' => $total * $this->harga_beli,
                    'menu_id' => $this->data_id,
                    'rand' => session()->get('rand'),
                ]
            );
        } else {
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Yang Anda Masukan Telah Melebihi Stok !",
            ]);
        }

        $this->reset('tambah');
        $this->emit('pembelianUpdated');
    }

    public function delete($id)
    {
        $data = Transaction::where('akun_id', session()->get('type'))->find($id);
        if (!empty($data)) {
            $data->delete();
        }

        $this->emit('pembelianUpdated');
    }

    public function render()
    {
        return view('livewire.main.cart.cart',
            [
                'billing' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get(),
                'total'   => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total'),
                'meja'    => Table::orderBy('id', 'desc')
                    ->where('akun_id', session()->get('type'))
                    ->get(),
                'tax'     => Tax::where('akun_id', session()->get('type'))->first(),
                'transaksi' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get(),
                'sum' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id'),
                'count' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total'),
                'toppings' => Topping::where('akun_id', session()->get('type'))
                    ->get(),
                'detailtopping' => DetailTopping::where('akun_id', session()->get('type'))
                    ->get(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}
