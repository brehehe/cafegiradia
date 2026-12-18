<?php

namespace App\Http\Livewire\Main\Main;

use App\Models\DetailTopping;
use App\Models\Menu;
use App\Models\Store;
use App\Models\Submenu;
use App\Models\Tax;
use App\Models\Topping;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;

class Detail extends Component
{
    public $menu_id;
    public $data_id, $nama_menu, $harga_jual, $harga_beli, $stok, $transaksi_id, $jumlah = 1, $type, $category_id = 0, $search, $total;
    public $selectTopping = [], $topping, $menus_id, $submenus_id;
    public $catatan;

    public function Submenu_id($menu_id, $submenu_id)
    {
        $this->menus_id = $menu_id;
        $this->submenus_id = $submenu_id;
    }

    public function updatedSelectTopping()
    {
        $total = 0;
        $detail = DetailTopping::where('akun_id', $this->type)
            ->get();
        foreach ($this->selectTopping as $value) {
            foreach ($detail->where('id', $value) as $result) {
                $total += $result->harga_topping;
            }
        }
        $this->total = $total ?? 0;
    }

    public function mount($type, $menu_id)
    {
        $this->type = $type;
        $this->menu_id = $menu_id;
        $data = Menu::where('akun_id', $this->type)->find($menu_id);
        $detail = Submenu::where('akun_id', session()->get('type'))->where('menu_id', $data->id)->where('opsi_variant', $data->opsi_variant)->first();
        $this->topping = json_decode($data->topping_id);
        if ($data->opsi_variant == 0) {
            $this->menus_id = $data->id;
            $this->submenus_id = $detail->id;
        } elseif ($data->opsi_variant == 1) {
            $this->menus_id = $data->id;
            $this->submenus_id = $detail->id;
        }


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

    public function increment()
    {
        $this->jumlah++;
    }

    public function decrement()
    {
        if ($this->jumlah <= 1) {
            # code...
        } else {
            $this->jumlah--;
        }
    }

    public function tambah()
    {
        $this->validate(
            [
                'jumlah' => 'required|numeric',
            ]
        );

        $harga = Submenu::where('akun_id', $this->type)
            ->where('menu_id', $this->menus_id)
            ->where('id', $this->submenus_id)
            ->first();

        if ($harga->avg_cost_ingridients) {
            $this->hpp = $harga->avg_cost_ingridients;
        } else {
            $this->hpp = $harga->avg_cost;
        }

        Transaction::create([
            'menu_id' => $this->menus_id,
            'submenu_id' => $this->submenus_id,
            'jumlah' => $this->jumlah,
            'total' => ($this->total + $harga->harga) * $this->jumlah,
            'hpp' => $this->hpp * $this->jumlah,
            'selectTopping' => json_encode($this->selectTopping),
            'catatan' => $this->catatan,
            'rand' => session()->get('rand'),
            'akun_id' => $this->type,
        ]);

        $this->reset(['transaksi_id', 'jumlah', 'total', 'jumlah', 'selectTopping', 'catatan']);

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Transaksi Telah Berhasil !",
        ]);

        $this->emit('pembelianUpdated');
        $this->emit('Popup');

    }

    public function detail($id)
    {
        $data = Menu::where('akun_id', $this->type)->find($id);
        $this->data_id = $data->id;
        $this->nama_menu = $data->nama_menu;
        $this->harga_jual = $data->harga_jual;
        $this->harga_beli = $data->harga_beli;
        $this->stok = $data->stok;

        $transaksi = Transaction::where('akun_id', $this->type)->where('rand', session()->get('rand'))->where('menu_id', $id)->first();
        if (!empty($transaksi)) {
            $this->transaksi_id = $transaksi->id;
            $this->rand = $transaksi->rand;
        } elseif (empty($transaksi)) {
        }

        $total = $this->jumlah;

        if ($this->stok == '0') {
            # code...
            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000,
                'type' => 'warning',
                'message' => "Stok $this->nama_menu Telah Habis !",
            ]);
        } else {
            if ($this->stok >= $this->jumlah) {
                Transaction::updateOrCreate(
                    [
                        'id' => $this->transaksi_id,
                        'menu_id' => $this->data_id,
                        'akun_id' => $this->type,
                        'rand' => session()->get('rand'),
                    ],
                    [
                        'jumlah' => $this->jumlah,
                        'total' => $this->jumlah * $this->harga_jual,
                        'hpp' => $this->jumlah * $this->harga_beli,
                        'menu_id' => $this->data_id,
                        'rand' => session()->get('rand'),
                    ]
                );
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'success',
                    'message' => "Berhasil Memilih $this->nama_menu !",
                ]);

            } else {
                $this->dispatchBrowserEvent('alert', [
                    'timer' => 3000,
                    'type' => 'warning',
                    'message' => "Telah Melebihi Stok !",
                ]);
            }

            $this->emit('pembelianUpdated');
        }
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
        return view('livewire.main.main.detail',
            [
                'menu' => Menu::where('akun_id', session()->get('type'))->find($this->menu_id),
                'random' => Menu::inRandomOrder()->limit(3)->get(),
                'transaksi' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->get(),
                'sum' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->count('menu_id'),
                'count' => Transaction::where('akun_id', session()->get('type'))->where('rand', session()->get('rand'))->sum('total'),
                'tax' => Tax::where('akun_id', session()->get('type'))->first(),
                'toko' => Store::where('akun_id', session()->get('type'))->first(),
                'toppings' => Topping::where('akun_id', session()->get('type'))
                    ->get(),
                'detailtopping' => DetailTopping::where('akun_id', session()->get('type'))
                    ->get(),
                'submenu' => Submenu::where('akun_id', session()->get('type'))
                    ->get(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}
